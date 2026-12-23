<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Amen Conseils accompagne les organisations en gouvernance TI, audit et conformité, données et IA responsable, et sécurité de la chaîne logicielle.">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('image/amen/favicon.png') }}"><link rel="apple-touch-icon" href="{{ asset('image/amen/apple-touch-icon.png') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ @filemtime(public_path('css/style.css')) }}"><title>@yield('title', 'Amen Conseils inc. | Gouvernance, audit et sécurité TI')</title>
</head><body><a class="skip-link" href="#contenu">Aller au contenu principal</a>
@include('partials.header')<main id="contenu">@yield('content')</main>@include('partials.footer')
</body></html>
