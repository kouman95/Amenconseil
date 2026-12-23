@extends('layouts.app')
@section('title', 'Contact | Amen Conseils inc.')
@section('content')
<section class="page-hero"><div class="wrap"><span class="eyebrow">Contact</span><h1>Demandez votre diagnostic</h1><p class="lead">Conformité ISO/IEC 27002:2022, maturité données et IA, ou chaîne logicielle : décrivez votre contexte, nous revenons vers vous avec la suite la plus utile.</p></div></section>
<section class="section"><div class="wrap contact-grid"><div><span class="eyebrow">Nous joindre</span><h2>Parlons de vos exigences</h2><p>Que vous ayez un audit à préparer, un projet d'IA à encadrer ou une chaîne logicielle à sécuriser, le premier échange sert à cadrer le besoin et le périmètre.</p>
<ul class="contact-info"><li><strong>Canada</strong><br>Québec (QC)</li><li><strong>Bénin</strong><br>Cotonou</li><li><strong>Courriel</strong><br><a href="mailto:info@amenconseils.ca">info@amenconseils.ca</a></li><li><strong>Diagnostics proposés</strong><br>Conformité ISO/IEC 27002:2022 · Maturité données et IA · Chaîne logicielle sécurisée</li></ul></div>
<div id="formulaire" class="form-card"><h2>Votre demande</h2>
@if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-error" role="alert">{{ $errors->has('form') ? $errors->first('form') : 'Veuillez vérifier les champs indiqués et réessayer.' }}</div>@endif
<form action="{{ route('form.process') }}" method="POST">@csrf
<div class="hp-field" aria-hidden="true"><label for="website">Ne pas remplir ce champ</label><input id="website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
<label for="name">Nom complet <span aria-hidden="true">*</span></label><input id="name" name="name" autocomplete="name" required maxlength="255" value="{{ old('name') }}">@error('name')<small class="field-error">{{ $message }}</small>@enderror
<label for="organisation">Organisation</label><input id="organisation" name="organisation" autocomplete="organization" maxlength="255" value="{{ old('organisation') }}">
<label for="email">Courriel <span aria-hidden="true">*</span></label><input id="email" type="email" name="email" autocomplete="email" required maxlength="255" value="{{ old('email') }}">@error('email')<small class="field-error">{{ $message }}</small>@enderror
<label for="phone">Téléphone</label><input id="phone" type="tel" name="phone" autocomplete="tel" maxlength="50" value="{{ old('phone') }}">
<label for="subject">Sujet <span aria-hidden="true">*</span></label><select id="subject" name="subject" required><option value="">Choisissez un sujet</option>@foreach(['Audit de sécurité et de conformité','Données et IA responsable','Chaîne logicielle sécurisée','Autre demande'] as $subject)<option value="{{ $subject }}" @selected(old('subject', request('sujet')) === $subject)>{{ $subject }}</option>@endforeach</select>@error('subject')<small class="field-error">{{ $message }}</small>@enderror
<label for="message">Message <span aria-hidden="true">*</span></label><textarea id="message" name="message" rows="6" required maxlength="5000">{{ old('message') }}</textarea>@error('message')<small class="field-error">{{ $message }}</small>@enderror
<p class="form-note">Les champs marqués d'un astérisque sont obligatoires.</p><button class="button" type="submit">Envoyer le message</button></form></div></div></section>
<section class="cta-band"><div class="wrap"><h2>Vous préférez écrire directement ?</h2><p>Envoyez-nous votre contexte par courriel et nous vous répondrons avec une proposition de démarche.</p><a class="button" href="mailto:info@amenconseils.ca">Écrire à Amen Conseils</a></div></section>
@endsection
