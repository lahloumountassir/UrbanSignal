@if($record->deletableBy(auth()->user()))
<div class="incident-actions">
    @if($record->editableBy(auth()->user()))
        <a href="{{ route('incidents.edit',$record) }}">Modifier</a>
    @endif
    <a class="delete-link" href="{{ route('incidents.confirm',$record) }}">Supprimer</a>
</div>
@endif
