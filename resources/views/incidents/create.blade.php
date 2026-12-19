@extends('layouts.app')
@php($editing = isset($incident))
@section('title', $editing ? 'Modifier le signalement' : 'Nouveau signalement')
@section('content')
<a href="{{ route('dashboard') }}">← Retour au tableau de bord</a><div class="heading"><div><span class="eyebrow">{{ $editing ? 'SIGNALEMENT N° '.$incident->id : 'NOUVEL INCIDENT' }}</span><h1>{{ $editing ? 'Modifier le signalement' : 'Signaler un problème urbain' }}</h1><p class="muted">Les champs avec * sont obligatoires.</p></div></div>
<div class="split"><section class="panel"><form action="{{ $editing ? route('incidents.update',$incident) : route('incidents.store') }}" method="post" enctype="multipart/form-data">@csrf
@if($editing) @method('PUT') @endif
<label for="title">Titre *</label><input id="title" name="title" maxlength="120" value="{{ old('title', $incident->title ?? null) }}" placeholder="Ex. Lampadaire en panne" required>
<label for="description">Description *</label><textarea id="description" name="description" rows="5" minlength="10" maxlength="2000" required placeholder="Décrivez ce que vous avez observé, sans données personnelles.">{{ old('description', $incident->description ?? null) }}</textarea>
<label for="address">Lieu / adresse de l’incident *</label><input id="address" name="address" maxlength="200" value="{{ old('address', $incident->address ?? null) }}" placeholder="Rue, quartier, ville" required>
<div class="two">@foreach(['category'=>'categories','priority'=>'priorities'] as $field=>$list)<div><label for="{{ $field }}">{{ $field==='category'?'Catégorie *':'Priorité *' }}</label><select name="{{ $field }}" id="{{ $field }}" required><option value="">Sélectionner</option>@foreach(config('urban.'.$list) as $key=>$label)<option value="{{ $key }}" @selected(old($field, $incident->$field ?? null)===$key)>{{ $label }}</option>@endforeach</select></div>@endforeach</div>
@if($editing && $incident->photo_path)
<p><a href="{{ route('incidents.photo',$incident) }}" target="_blank" rel="noopener">Voir la photo actuelle</a>. Laissez le champ vide pour la conserver.</p>
@endif
<label for="photo">Photo facultative (4 Mo maximum)</label><input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"><p class="hint">Évitez les visages, plaques et informations identifiantes.</p><button class="btn full">{{ $editing ? 'Enregistrer les modifications' : 'Envoyer le signalement' }}</button>
@if($editing)<p><a href="{{ route('incidents.show',$incident) }}">Annuler</a></p>@endif
</form></section>
<aside class="panel assistant"><span class="eyebrow">ASSISTANT INTELLIGENT</span><h2>Besoin d'aide ?</h2><p>À partir de votre description, l'assistant propose une catégorie et une priorité. Vous pouvez les corriger avant d'envoyer.</p><p class="hint">@if(config('urban.ai_driver')==='openai') Avec votre accord, seule la description sera envoyée au fournisseur IA externe. @else La catégorie est estimée par un modèle de Bayes naïf local. Des règles simples proposent la priorité. Aucune donnée ne quitte le serveur. @endif</p><button id="suggest" class="btn full" type="button" data-url="{{ route('assistant.suggest') }}">Analyser ma description</button><div id="assistant-result" class="assistant-result" aria-live="polite" hidden></div><div class="notice">L'assistant ne remplace pas les services de secours ni la décision humaine.</div></aside></div>
@endsection
