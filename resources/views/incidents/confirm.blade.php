@extends('layouts.app')
@section('title','Confirmer la suppression')
@section('content')
<section class="panel delete-panel">
    <span class="eyebrow">SIGNALEMENT N° {{ $incident->id }}</span>
    <h1>Supprimer ce signalement ?</h1>
    <h2>{{ $incident->title }}</h2>
    <p>{{ $incident->address }}</p>
    <p>{{ $incident->user->name }} · {{ config('urban.statuses.'.$incident->status) }}</p>
    <p class="notice">Cette action est définitive. Le dossier, son historique et sa photo éventuelle seront supprimés.</p>
    <form action="{{ route('incidents.destroy',$incident) }}" method="post" class="incident-actions">
        @csrf
        @method('DELETE')
        <a href="{{ route('incidents.show',$incident) }}">Annuler</a>
        <button type="submit" name="confirmation" value="{{ $incident->id }}" class="btn delete-link">Supprimer définitivement</button>
    </form>
</section>
@endsection
