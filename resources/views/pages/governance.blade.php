@extends('layouts.app')
@section('title', 'Gouvernance et sécurité de l’information | Amen Conseils inc.')
@php
    $fileSize = fn (string $file) => is_file(public_path('documents/'.$file))
        ? number_format(filesize(public_path('documents/'.$file)) / 1024, 0, ',', "\u{202F}")."\u{202F}Ko"
        : null;

    $icons = [
        'shield' => '<path d="M12 3 4 6v6c0 5 3.4 8 8 9 4.6-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'monitor' => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>',
        'lock' => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/><path d="M12 15v2"/>',
        'alert' => '<path d="M12 3 2 20h20z"/><path d="M12 10v4M12 17h.01"/>',
        'radar' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/><path d="M11 8v3l2 2"/>',
    ];

    $parent = [
        'id' => 'pol-001', 'code' => 'AC-SSI-POL-001', 'type' => 'Politique mère', 'icon' => 'shield', 'pages' => 4,
        'file' => 'AC-SSI-POL-001-Politique-securite-information.pdf',
        'title' => 'Politique de sécurité de l’information',
        'text' => 'L’engagement de la direction, les objectifs de sécurité, les principes minimaux que nous appliquons à chacun de nos mandats et les délais de notification des incidents. Elle fonde l’ensemble de notre cadre documentaire.',
        'points' => ['Système de management fondé sur ISO/IEC 27001:2022', 'Cinq objectifs de sécurité mesurables', 'Respect de la Loi 25 et des exigences contractuelles de nos clients'],
    ];

    $documents = [
        [
            'id' => 'pol-002', 'code' => 'AC-SSI-POL-002', 'type' => 'Politique', 'icon' => 'monitor', 'pages' => 4,
            'file' => 'AC-SSI-POL-002-Politique-utilisation-acceptable.pdf',
            'title' => 'Politique d’utilisation acceptable',
            'text' => 'Ce qui est permis et interdit sur nos ressources informatiques et sur celles de nos clients : comptes, postes, courriel, stockage et outils d’IA.',
            'points' => ['Comptes nominatifs et authentification multifacteur', 'Surveillance proportionnée, dans le respect de la Loi 25', 'Signalement immédiat de tout incident ou soupçon'],
        ],
        [
            'id' => 'pro-001', 'code' => 'AC-SSI-PRO-001', 'type' => 'Processus', 'icon' => 'lock', 'pages' => 6,
            'file' => 'AC-SSI-PRO-001-Gestion-engagements-confidentialite.pdf',
            'title' => 'Gestion des engagements de confidentialité',
            'text' => 'Comment chaque employé et chaque sous-contractant signe, renouvelle puis clôt son engagement de confidentialité pour les mandats de nos clients.',
            'points' => ['Pas d’engagement signé et enregistré, pas d’accès', 'Rappel annuel et attestation de fin d’affectation', 'Obligations reportées aux sous-contractants'],
        ],
        [
            'id' => 'pro-002', 'code' => 'AC-SSI-PRO-002', 'type' => 'Processus', 'icon' => 'alert', 'pages' => 7,
            'file' => 'AC-SSI-PRO-002-Gestion-incidents-securite.pdf',
            'title' => 'Gestion des incidents de sécurité',
            'text' => 'Détection, qualification, notification aux clients, atténuation et actions correctives, avec une prise en charge 24/7 pour les services d’exploitation.',
            'points' => ['Quatre niveaux de gravité, de P1 critique à P4 faible', 'Notification au client : cible de 4 h pour un incident critique', 'Rapport préliminaire sous 72 h, rapport final sous 30 jours'],
        ],
        [
            'id' => 'pro-003', 'code' => 'AC-SSI-PRO-003', 'type' => 'Processus', 'icon' => 'radar', 'pages' => 7,
            'file' => 'AC-SSI-PRO-003-Gestion-vulnerabilites-techniques.pdf',
            'title' => 'Gestion des vulnérabilités techniques',
            'text' => 'Veille, évaluation, priorisation et diffusion des correctifs pour les solutions que nous revendons et déployons en mode autohébergé chez nos clients.',
            'points' => ['Priorités de critique à faible, selon le score CVSS et l’exploitation connue', 'Avis au client sous 24 h après l’évaluation d’une vulnérabilité critique', 'Trousse de remédiation avec procédure de retour arrière'],
        ],
    ];

    $steps = [
        ['t' => '1 h', 'l' => 'Signalement interne', 'd' => 'Au plus tard après la découverte d’un événement suspect'],
        ['t' => '4 h', 'l' => 'Qualification', 'd' => 'Gravité, périmètre et clients touchés'],
        ['t' => '4 h', 'l' => 'Notification du client', 'd' => 'Cible pour un incident critique, 24 h au maximum'],
        ['t' => '72 h', 'l' => 'Rapport préliminaire', 'd' => 'Après la notification : cause probable, impact, mesures'],
        ['t' => '30 j', 'l' => 'Rapport final', 'd' => 'Après la clôture, avec le plan d’actions correctives'],
    ];
@endphp
@section('content')
<section class="page-hero gov-hero"><div class="wrap">
    <span class="eyebrow">Gouvernance et sécurité</span>
    <h1>Notre cadre de sécurité de l’information</h1>
    <p class="lead">Protéger l’information de nos clients est au cœur de notre métier. Nos politiques et nos processus sont documentés, approuvés par la direction et révisés chaque année. Consultez-les ou téléchargez-les ci-dessous.</p>
    <ul class="gov-badges" aria-label="Référentiels de référence">
        <li>ISO/IEC 27001:2022</li><li>ISO/IEC 27002:2022</li><li>NIST CSF 2.0</li><li>COBIT 2019</li><li>Loi 25 (Québec)</li>
    </ul>
</div></section>

<section class="section gov-figures-section"><div class="wrap">
    <div class="gov-figures">
        <div><strong>5</strong><span>documents de référence publiés</span></div>
        <div><strong>1 h</strong><span>pour signaler en interne un événement suspect</span></div>
        <div><strong>4 h</strong><span>cible de notification d’un incident critique</span></div>
        <div><strong>1×/an</strong><span>revue minimale de chaque document</span></div>
    </div>
</div></section>

<section class="section section-tint" id="documents"><div class="wrap">
    <div class="section-heading"><span class="eyebrow">Documents officiels</span><h2>Une politique mère, des processus qui la mettent en œuvre</h2><p class="lead">Chaque document porte un code unique, un propriétaire désigné et une date de revue. Tous sont en version 1.0, approuvés par le président le 1er avril 2026.</p></div>

    <article class="doc-featured" id="{{ $parent['id'] }}">
        <div class="doc-featured-main">
            <div class="doc-tags"><span class="doc-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$parent['icon']] !!}</svg></span><span class="doc-type">{{ $parent['type'] }}</span><span class="doc-code">{{ $parent['code'] }}</span></div>
            <h3>{{ $parent['title'] }}</h3>
            <p>{{ $parent['text'] }}</p>
            <div class="doc-actions">
                <a class="button" href="{{ asset('documents/'.$parent['file']) }}" target="_blank" rel="noopener" aria-label="Consulter : {{ $parent['title'] }} (PDF)">Consulter le document</a>
                <a class="button button-ghost" href="{{ asset('documents/'.$parent['file']) }}" download="{{ $parent['file'] }}" aria-label="Télécharger : {{ $parent['title'] }} (PDF)">Télécharger le PDF</a>
            </div>
        </div>
        <div class="doc-featured-side">
            <h4>À retenir</h4>
            <ul class="doc-points">@foreach($parent['points'] as $point)<li>{{ $point }}</li>@endforeach</ul>
            <p class="doc-file-meta">PDF · {{ $parent['pages'] }} pages @if($fileSize($parent['file']))· {{ $fileSize($parent['file']) }}@endif · Version 1.0</p>
        </div>
    </article>

    <div class="doc-link" aria-hidden="true"><span>Mise en œuvre par</span></div>

    <div class="doc-grid">
        @foreach($documents as $doc)
        <article class="doc-card" id="{{ $doc['id'] }}">
            <div class="doc-tags"><span class="doc-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$doc['icon']] !!}</svg></span><span class="doc-type">{{ $doc['type'] }}</span><span class="doc-code">{{ $doc['code'] }}</span></div>
            <h3>{{ $doc['title'] }}</h3>
            <p>{{ $doc['text'] }}</p>
            <ul class="doc-points">@foreach($doc['points'] as $point)<li>{{ $point }}</li>@endforeach</ul>
            <p class="doc-file-meta">PDF · {{ $doc['pages'] }} pages @if($fileSize($doc['file']))· {{ $fileSize($doc['file']) }}@endif · Version 1.0</p>
            <div class="doc-actions">
                <a class="button button-small" href="{{ asset('documents/'.$doc['file']) }}" target="_blank" rel="noopener" aria-label="Consulter : {{ $doc['title'] }} (PDF)">Consulter</a>
                <a class="button button-small button-outline" href="{{ asset('documents/'.$doc['file']) }}" download="{{ $doc['file'] }}" aria-label="Télécharger : {{ $doc['title'] }} (PDF)">Télécharger</a>
            </div>
        </article>
        @endforeach
    </div>
</div></section>

<section class="section" id="delais"><div class="wrap">
    <div class="section-heading"><span class="eyebrow">En cas d’incident</span><h2>Des délais clairs, dès la découverte</h2><p class="lead">Lorsqu’un incident touche un client, chaque étape a un délai cible. Un délai contractuel plus court prime toujours.</p></div>
    <ol class="gov-timeline">
        @foreach($steps as $i => $step)
        <li><span class="gov-dot" aria-hidden="true">{{ $i + 1 }}</span><strong>{{ $step['t'] }}</strong><b>{{ $step['l'] }}</b><span>{{ $step['d'] }}</span></li>
        @endforeach
    </ol>
    <p class="gov-source">Source : Processus de gestion des incidents de sécurité (AC-SSI-PRO-002), section 7, et Politique de sécurité de l’information (AC-SSI-POL-001), section 6.</p>
</div></section>

<section class="section section-tint"><div class="wrap gov-note">
    <div><span class="eyebrow">Version à jour</span><h2>Revue annuelle, suivi rigoureux</h2></div>
    <p>Les documents publiés sont les versions approuvées en vigueur. La prochaine revue aura lieu au plus tard le 1er avril 2027, ou plus tôt en cas de changement important. Pour obtenir une version à jour ou répondre à une exigence particulière de votre organisation, écrivez-nous.</p>
</div></section>

<section class="cta-band"><div class="wrap"><span class="eyebrow">Gouvernance et sécurité</span><h2>Une question sur notre cadre de sécurité ?</h2><p>Nos équipes vous expliquent comment ces règles s’appliquent concrètement à vos mandats.</p><a class="button" href="{{ route('contact') }}">Nous contacter</a></div></section>
@endsection
