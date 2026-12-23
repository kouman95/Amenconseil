@extends('layouts.app')
@section('title', 'Page introuvable | Amen Conseils inc.')
@section('content')
<section class="page-hero"><div class="wrap"><span class="eyebrow">Erreur 404</span><h1>Cette page est introuvable</h1><p class="lead">La page recherchée n’existe pas ou a été déplacée.</p><a class="button" href="{{ route('home') }}">Retour à l’accueil</a></div></section>
@endsection
