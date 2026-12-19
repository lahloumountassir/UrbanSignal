@extends('layouts.app')
@section('title','Connexion')
@section('content')
<section class="panel auth"><span class="eyebrow">ESPACE PERSONNEL</span><h1>Connexion</h1><p class="muted">Accédez à votre espace UrbanSignal.</p><form method="post" action="{{ route('login.submit') }}">@csrf <label for="email">Adresse e-mail</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required><label for="password">Mot de passe</label><input id="password" type="password" name="password" autocomplete="current-password" required><button class="btn full">Se connecter</button></form><p class="muted">Pas encore de compte ? <a href="{{ route('register') }}">Inscription</a></p></section>
@endsection
