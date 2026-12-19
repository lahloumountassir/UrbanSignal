<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title','UrbanSignal') | UrbanSignal</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"><script defer src="{{ asset('js/app.js') }}"></script></head>
<body><header class="top"><div class="nav"><a class="brand" href="{{ route('home') }}"><span class="logo">U</span> Urban<span>Signal</span></a><nav aria-label="Navigation principale">
@auth <a href="{{ route('dashboard') }}">Tableau de bord</a><a href="{{ route('incidents.create') }}">Signaler</a><span class="role">{{ auth()->user()->isAdmin() ? 'Administration' : auth()->user()->name }}</span><form action="{{ route('logout') }}" method="post">@csrf<button class="navbtn">Déconnexion</button></form>
@else <a href="{{ route('login') }}">Connexion</a><a class="btn small" href="{{ route('register') }}">Inscription</a> @endauth
</nav></div></header><main class="container">
@if(session('warning'))<div class="alert error" role="alert">{{ session('warning') }}</div>@endif
@if(session('success'))<div class="alert success" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert error" role="alert"><strong>Veuillez vérifier les informations.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main><footer>UrbanSignal · Projet académique Laravel MVC · Service de démonstration, non relié à une municipalité.</footer></body></html>
