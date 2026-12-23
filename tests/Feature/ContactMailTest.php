<?php

namespace Tests\Feature;

use App\Models\MailLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMailTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Jean Tremblay',
            'organisation' => 'ACME',
            'email' => 'jean@example.com',
            'phone' => '418-555-0000',
            'subject' => 'Autre demande',
            'message' => "Bonjour,\nTest d'envoi é à ç.",
        ], $override);
    }

    public function test_envoi_reussi_est_trace_en_base(): void
    {
        $this->post('/contact', $this->payload())->assertRedirect('/contact')->assertSessionHas('success');

        $log = MailLog::sole();
        $this->assertSame('sent', $log->status);
        $this->assertSame(config('amen.contact_recipient'), $log->to_address);
        $this->assertSame('jean@example.com', $log->reply_to);
        $this->assertSame('contact@amenconseils.ca', $log->from_address);
        $this->assertStringContainsString('Jean Tremblay', $log->body);
        $this->assertNotNull($log->sent_at);
        $this->assertNotNull($log->message_id);
        $this->assertNull($log->error);
    }

    public function test_echec_smtp_est_trace_avec_erreur(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => '127.0.0.1',
            'mail.mailers.smtp.port' => 1, // port fermé -> échec de connexion
            'mail.mailers.smtp.scheme' => 'smtp',
        ]);

        $this->post('/contact', $this->payload())->assertSessionHasErrors('form');

        $log = MailLog::sole();
        $this->assertSame('failed', $log->status);
        $this->assertNotEmpty($log->error);
        $this->assertNull($log->sent_at);
    }

    public function test_champ_piege_et_validation_ne_laissent_aucune_trace(): void
    {
        $this->post('/contact', $this->payload(['website' => 'http://spam']))->assertRedirect('/contact');
        $this->post('/contact', $this->payload(['email' => 'pas-un-courriel']))->assertSessionHasErrors('email');

        $this->assertSame(0, MailLog::count());
    }

    public function test_configuration_smtp_attendue(): void
    {
        // Valeurs lues depuis .env (hors phpunit qui force MAIL_MAILER=array)
        $this->assertSame('srv14.swhc.ca', config('mail.mailers.smtp.host'));
        $this->assertEquals(465, config('mail.mailers.smtp.port'));
        $this->assertSame('smtps', config('mail.mailers.smtp.scheme'));
        $this->assertSame('contact@amenconseils.ca', config('mail.mailers.smtp.username'));
    }
}
