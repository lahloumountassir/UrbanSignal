<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Models\Incident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
class IncidentTest extends TestCase {
 use RefreshDatabase;
 private function citizen(string $email='citizen@test.local'): User{return User::create(['name'=>'Citoyen','email'=>$email,'password'=>'Password123!'])->refresh();}
 private function admin(): User{$u=$this->citizen('admin@test.local');$u->forceFill(['role'=>'admin'])->save();return $u;}
 private function data(): array{return ['title'=>'Trou dans la rue','description'=>'Un nid de poule dangereux sur la route.','address'=>'Rue Test','category'=>'voirie','priority'=>'haute'];}
 private function createIncident(User $u): Incident{return $u->incidents()->create($this->data()+['status'=>'nouveau']);}
 public function test_guest_redirected():void{$this->get(route('dashboard'))->assertRedirect(route('login'));}
 public function test_registration_cannot_create_admin():void{$this->post(route('register.submit'),['name'=>'Test','email'=>'new@test.local','password'=>'Password123!','password_confirmation'=>'Password123!','role'=>'admin'])->assertRedirect(route('dashboard'));$this->assertDatabaseHas('users',['email'=>'new@test.local','role'=>'citizen']);}
 public function test_citizen_creates_and_tracks():void{$u=$this->citizen();$this->actingAs($u)->post(route('incidents.store'),$this->data())->assertRedirect();$i=Incident::firstOrFail();$this->assertDatabaseHas('incidents',['user_id'=>$u->id,'status'=>'nouveau']);$this->assertDatabaseHas('status_updates',['incident_id'=>$i->id,'new_status'=>'nouveau']);$this->get(route('incidents.show',$i))->assertOk()->assertSee('Trou dans la rue');}
 public function test_required_fields():void{$this->actingAs($this->citizen())->post(route('incidents.store'),[])->assertSessionHasErrors(['title','description','address','category','priority']);}
 public function test_other_citizen_cannot_read_or_change():void{$i=$this->createIncident($this->citizen());$this->actingAs($this->citizen('other@test.local'))->get(route('incidents.show',$i))->assertForbidden();$this->get(route('incidents.photo',$i))->assertForbidden();$this->patch(route('incidents.status',$i),['status'=>'en_cours'])->assertForbidden();}
 public function test_admin_updates_and_history():void{$i=$this->createIncident($this->citizen());$this->actingAs($this->admin())->patch(route('incidents.status',$i),['status'=>'en_cours','note'=>'Prise en charge'])->assertRedirect();$this->assertDatabaseHas('incidents',['id'=>$i->id,'status'=>'en_cours']);$this->assertDatabaseHas('status_updates',['incident_id'=>$i->id,'old_status'=>'nouveau','new_status'=>'en_cours']);$this->patch(route('incidents.status',$i),['status'=>'resolu'])->assertRedirect();$this->assertDatabaseHas('incidents',['id'=>$i->id,'status'=>'resolu']);}
 public function test_invalid_transition():void{$i=$this->createIncident($this->citizen());$this->actingAs($this->admin())->patch(route('incidents.status',$i),['status'=>'resolu'])->assertSessionHasErrors('status');}
 public function test_local_assistant():void{$this->actingAs($this->citizen())->postJson(route('assistant.suggest'),['description'=>'Un lampadaire est en panne depuis hier.'])->assertOk()->assertJson(['category'=>'eclairage','source'=>'local']);}
 public function test_api_response_is_validated():void{config(['urban.ai_driver'=>'openai','urban.openai_key'=>'fake','urban.openai_model'=>'fake']);Http::fake(['api.openai.com/*'=>Http::response(['choices'=>[['message'=>['content'=>'{"category":"eau","priority":"haute","advice":"Contactez les secours si nécessaire."}']]]])]);$this->actingAs($this->citizen())->postJson(route('assistant.suggest'),['description'=>'Fuite d’eau sur la route.'])->assertOk()->assertJson(['category'=>'eau','source'=>'openai']);}
 public function test_api_failure_falls_back():void{config(['urban.ai_driver'=>'openai','urban.openai_key'=>'fake','urban.openai_model'=>'fake']);Http::fake(['api.openai.com/*'=>Http::response([],503)]);$this->actingAs($this->citizen())->postJson(route('assistant.suggest'),['description'=>'Une fuite d’eau dans la rue.'])->assertOk()->assertJson(['category'=>'eau','source'=>'fallback']);}
}
