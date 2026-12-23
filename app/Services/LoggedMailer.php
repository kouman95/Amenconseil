<?php

namespace App\Services;

use App\Models\MailLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Envoie un courriel HTML et garde une trace de chaque tentative
 * (en attente → envoyé / échec) dans la table MySQL `mail_logs`.
 */
class LoggedMailer
{
    public function sendHtml(string $to, string $subject, string $html, ?string $replyTo = null, ?string $replyToName = null, ?string $ip = null): void
    {
        $log = $this->record([
            'status' => MailLog::PENDING,
            'mailer' => config('mail.default'),
            'from_address' => config('mail.from.address'),
            'to_address' => $to,
            'reply_to' => $replyTo,
            'subject' => $subject,
            'body' => $html,
            'ip_address' => $ip,
        ]);

        try {
            $sent = Mail::html($html, function ($mail) use ($to, $subject, $replyTo, $replyToName) {
                $mail->to($to)->subject($subject);
                if ($replyTo) {
                    $mail->replyTo($replyTo, $replyToName);
                }
            });

            $this->update($log, [
                'status' => MailLog::SENT,
                'message_id' => $sent?->getSymfonySentMessage()?->getMessageId(),
                'sent_at' => now(),
            ]);
        } catch (Throwable $e) {
            $this->update($log, [
                'status' => MailLog::FAILED,
                'error' => mb_substr($e::class.': '.$e->getMessage(), 0, 5000),
            ]);

            throw $e;
        }
    }

    // La journalisation ne doit jamais empêcher l'envoi : en cas de panne MySQL, on retombe sur le fichier de log.
    private function record(array $attributes): ?MailLog
    {
        try {
            return MailLog::create($attributes);
        } catch (Throwable $e) {
            Log::error('Journal courriel (MySQL) indisponible', ['erreur' => $e->getMessage(), 'courriel' => $attributes['to_address'] ?? null]);

            return null;
        }
    }

    private function update(?MailLog $log, array $attributes): void
    {
        if (! $log) {
            return;
        }

        try {
            $log->update($attributes);
        } catch (Throwable $e) {
            Log::error('Mise à jour du journal courriel impossible', ['erreur' => $e->getMessage(), 'id' => $log->id]);
        }
    }
}
