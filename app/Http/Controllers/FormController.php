<?php

namespace App\Http\Controllers;

use App\Services\LoggedMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class FormController extends Controller
{
    private const SUBJECTS = [
        'Audit de sécurité et de conformité',
        'Données et IA responsable',
        'Chaîne logicielle sécurisée',
        'Autre demande',
    ];

    public function submit(Request $request, LoggedMailer $mailer): RedirectResponse
    {
        // Champ-piège pour réduire les envois automatisés.
        if ($request->filled('website')) {
            return redirect()->route('contact')->with('success', 'Merci, votre demande a bien été transmise.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organisation' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['required', 'string', 'in:'.implode(',', self::SUBJECTS)],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required' => 'Veuillez indiquer votre nom.',
            'email.required' => 'Veuillez indiquer votre adresse courriel.',
            'email.email' => 'Veuillez saisir une adresse courriel valide.',
            'subject.required' => 'Veuillez choisir un sujet.',
            'subject.in' => 'Le sujet choisi n’est pas valide.',
            'message.required' => 'Veuillez écrire votre message.',
            'message.max' => 'Votre message ne peut dépasser 5 000 caractères.',
        ]);

        $html = collect([
            'Nom' => $data['name'],
            'Organisation' => $data['organisation'] ?? '',
            'Courriel' => $data['email'],
            'Téléphone' => $data['phone'] ?? '',
            'Sujet' => $data['subject'],
            'Message' => $data['message'],
        ])->filter(fn ($value) => $value !== '')
          ->map(fn ($value, $label) => '<p><strong>'.e($label).' :</strong><br>'.nl2br(e($value)).'</p>')
          ->implode('');

        try {
            $mailer->sendHtml(
                to: config('amen.contact_recipient'),
                subject: 'Demande du site Amen Conseils — '.$data['subject'],
                html: $html,
                replyTo: $data['email'],
                replyToName: $data['name'],
                ip: $request->ip(),
            );
        } catch (Throwable $exception) {
            Log::error('Échec de l’envoi du formulaire Amen Conseils', ['exception' => $exception->getMessage()]);
            return back()->withInput()->withErrors([
                'form' => 'Le message n’a pas pu être envoyé pour le moment. Veuillez réessayer ou nous écrire directement à info@amenconseils.ca.',
            ]);
        }

        return redirect()->route('contact')->with('success', 'Merci, votre demande a bien été envoyée. Nous vous répondrons dès que possible.');
    }
}
