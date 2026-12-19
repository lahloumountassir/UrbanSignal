@extends('layouts.app')
@section('title','Accès refusé')
@section('content')<section class="panel auth"><h1>Accès refusé</h1><p>Vous n'êtes pas autorisé à accéder à ce signalement ou à cette action.</p><a class="btn" href="{{ route('home') }}">Retour à l'accueil</a></section>@endsection
