<?php
namespace App\Http\Controllers;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class IncidentController {
 public function index(Request $r){
  $base=Incident::query();if(!$r->user()->isAdmin())$base->where('user_id',$r->user()->id);
  $stats=['total'=>(clone $base)->count()];foreach(array_keys(config('urban.statuses')) as $s)$stats[$s]=(clone $base)->where('status',$s)->count();
  $filters=$r->validate(['status'=>['nullable',Rule::in(array_keys(config('urban.statuses')))],'category'=>['nullable',Rule::in(array_keys(config('urban.categories')))],'priority'=>['nullable',Rule::in(array_keys(config('urban.priorities')))]]);
  foreach($filters as $key=>$value)if($value)$base->where($key,$value);
  $incidents=$base->with('user')->latest()->paginate(10)->withQueryString();return view('incidents.index',compact('incidents','stats'));
 }
 public function create(){return view('incidents.create');}
 public function store(Request $r){
  $data=$this->validatedFields($r);
  unset($data['photo']);$path=$r->hasFile('photo')?$r->file('photo')->store('incidents','local'):null;
  try{$incident=DB::transaction(function()use($r,$data,$path){$incident=$r->user()->incidents()->create(array_merge($data,['photo_path'=>$path,'status'=>'nouveau']));$incident->updates()->create(['user_id'=>$r->user()->id,'old_status'=>null,'new_status'=>'nouveau','note'=>'Signalement enregistré.']);return $incident;});}catch(\Throwable $e){if($path)Storage::disk('local')->delete($path);throw $e;}
  return redirect()->route('incidents.show',$incident)->with('success','Votre signalement a été enregistré.');
 }
 private function authorizeRead(Request $r, Incident $incident): void {abort_unless($r->user()->isAdmin() || $incident->user_id===$r->user()->id,403);}
 public function show(Request $r, Incident $incident){$this->authorizeRead($r,$incident);$incident->load(['user','updates'=>fn($q)=>$q->oldest()->orderBy('id'),'updates.user']);return view('incidents.show',compact('incident'));}
 public function photo(Request $r, Incident $incident){$this->authorizeRead($r,$incident);abort_unless($incident->photo_path && Storage::disk('local')->exists($incident->photo_path),404);return Storage::disk('local')->response($incident->photo_path,null,['X-Content-Type-Options'=>'nosniff','Cache-Control'=>'private, no-store']);}
 public function updateStatus(Request $r, Incident $incident){
  abort_unless($r->user()->isAdmin(),403);
  $data=$r->validate(['status'=>['required',Rule::in(array_keys(config('urban.statuses')))],'note'=>'nullable|string|max:500']);
  DB::transaction(function()use($r,$incident,$data){$item=Incident::query()->lockForUpdate()->findOrFail($incident->id);$old=$item->status;$allowed=['nouveau'=>['en_cours'],'en_cours'=>['resolu'],'resolu'=>['en_cours']];if(!in_array($data['status'],$allowed[$old],true))throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'Transition de statut non autorisée.']);$item->update(['status'=>$data['status']]);$item->updates()->create(['user_id'=>$r->user()->id,'old_status'=>$old,'new_status'=>$data['status'],'note'=>$data['note']??null]);});
  return back()->with('success','Statut mis à jour.');
 }

 private function validatedFields(Request $r): array
 {
     return $r->validate(['title'=>'required|string|max:120','description'=>'required|string|min:10|max:2000','address'=>'required|string|max:200','category'=>['required',Rule::in(array_keys(config('urban.categories')))],'priority'=>['required',Rule::in(array_keys(config('urban.priorities')))],'photo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096']);
 }

 public function edit(Request $r, Incident $incident)
 {
     abort_unless($incident->editableBy($r->user()), 403);
     return view('incidents.create', compact('incident'));
 }

 public function update(Request $r, Incident $incident)
 {
     abort_unless($incident->editableBy($r->user()), 403);
     $data = $this->validatedFields($r);
     unset($data['photo']);
     $newPath = $r->file('photo')?->store('incidents', 'local');
     try {
         $oldPath = DB::transaction(function () use ($incident, $r, $newPath, $data) {
             $item = Incident::lockForUpdate()->findOrFail($incident->id);
             abort_unless($item->editableBy($r->user()), 403);
             $old = $item->photo_path;
             if ($newPath) $data['photo_path'] = $newPath;
             $item->update($data);
             return $newPath ? $old : null;
         });
     } catch (\Throwable $error) {
         $this->removePhoto($newPath);
         throw $error;
     }
     $this->removePhoto($oldPath);
     return redirect()->route('incidents.show', $incident)->with('success', 'Modifications enregistrées.');
 }

 public function confirmDelete(Request $r, Incident $incident)
 {
     abort_unless($incident->deletableBy($r->user()), 403);
     return view('incidents.confirm', compact('incident'));
 }

 public function destroy(Request $r, Incident $incident)
 {
     abort_unless($incident->deletableBy($r->user()), 403);
     $r->validate(['confirmation' => ['required', 'in:'.$incident->id]]);
     $path = DB::transaction(function () use ($r, $incident) {
         $item = Incident::lockForUpdate()->findOrFail($incident->id);
         abort_unless($item->deletableBy($r->user()), 403);
         $item->delete(); // La clé étrangère supprime aussi les événements associés.
         return $item->photo_path;
     });
     $this->removePhoto($path);
     return redirect()->route('dashboard')->with('success', 'Signalement n° '.$incident->id.' supprimé.');
 }

 private function removePhoto(?string $path): void
 {
     if (!$path) return;
     try {
         Storage::disk('local')->delete($path);
     } catch (\Throwable $error) {
         report($error);
         session()->flash('warning','La photo n’a pas pu être effacée du disque. Contactez l’administrateur.');
     }
 }
}
