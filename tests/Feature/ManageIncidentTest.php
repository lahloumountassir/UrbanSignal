<?php
namespace Tests\Feature;

use App\Models\User;
use App\Models\Incident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManageIncidentTest extends TestCase
{
    use RefreshDatabase;
    private User $owner;
    private User $other;
    private Incident $item;
    private array $fields = ['title'=>'Panne à Salé','address'=>'Rue Fleurie','description'=>'Lampadaire éteint depuis lundi','category'=>'eclairage','priority'=>'normale'];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->owner=User::create(['name'=>'Test','email'=>'a@test.local','password'=>'exemple123']);
        $this->other=User::create(['name'=>'Autre','email'=>'b@test.local','password'=>'exemple456']);
        $this->actingAs($this->owner)->post(route('incidents.store'),$this->fields)->assertRedirect();
        $this->item=Incident::firstOrFail();
        $this->item->update(['photo_path'=>'incidents/a.png']);
        Storage::disk('local')->put('incidents/a.png','test');
    }

    public function test_form_and_edit_leave_status_and_photo_intact(): void
    {
        $this->get(route('incidents.create'))->assertOk();
        $this->get(route('dashboard'))->assertSee('Modifier')->assertSee('Supprimer');
        $this->get(route('incidents.edit',$this->item))->assertOk()->assertSee('Panne à Salé')->assertSee('Voir la photo actuelle');
        $this->fields['title']='Panne corrigée';
        $this->put(route('incidents.update',$this->item),$this->fields+['status'=>'resolu','user_id'=>$this->other->id])->assertRedirect();
        $this->assertDatabaseHas('incidents',['title'=>'Panne corrigée','status'=>'nouveau','user_id'=>$this->owner->id,'photo_path'=>'incidents/a.png']);
        Storage::disk('local')->assertExists('incidents/a.png');
    }

    public function test_owner_must_confirm_before_deletion(): void
    {
        $this->get(route('incidents.confirm',$this->item))->assertOk()->assertSee('Annuler')->assertSee('Supprimer définitivement');
        $this->delete(route('incidents.destroy',$this->item))->assertSessionHasErrors('confirmation');
        $this->assertDatabaseCount('incidents',1);
        $this->delete(route('incidents.destroy',$this->item),['confirmation'=>$this->item->id])->assertRedirect(route('dashboard'));
        $this->assertDatabaseCount('incidents',0);
        $this->assertDatabaseCount('status_updates',0);
        Storage::disk('local')->assertMissing('incidents/a.png');
    }

    private function blocked(): void
    {
        $this->get(route('incidents.edit',$this->item))->assertForbidden();
        $this->put(route('incidents.update',$this->item),$this->fields)->assertForbidden();
        $this->get(route('incidents.confirm',$this->item))->assertForbidden();
        $this->delete(route('incidents.destroy',$this->item),['confirmation'=>$this->item->id])->assertForbidden();
        $this->get(route('dashboard'))->assertDontSee('Supprimer')->assertDontSee('Modifier');
        Storage::disk('local')->assertExists('incidents/a.png');
    }

    public function test_other_citizen_is_blocked(): void
    {
        $this->actingAs($this->other);
        $this->blocked();
    }

    public function test_owner_blocked_after_processing_starts(): void
    {
        foreach (['en_cours','resolu'] as $status) {
            $this->item->update(compact('status'));
            $this->blocked();
        }
    }

    public function test_admin_deletes_individually_on_all_statuses(): void
    {
        $this->other->forceFill(['role'=>'admin'])->save();
        $this->actingAs($this->other);
        foreach (['nouveau','en_cours','resolu'] as $status) {
            $i=$this->owner->incidents()->create($this->fields+compact('status'));
            $this->get(route('incidents.show',$i))->assertSee('Supprimer')->assertDontSee('Modifier');
            $this->get(route('incidents.edit',$i))->assertForbidden();
            $this->delete(route('incidents.destroy',$i),['confirmation'=>$i->id])->assertRedirect(route('dashboard'));
            $this->assertDatabaseMissing('incidents',['id'=>$i->id]);
        }
        $this->assertDatabaseCount('incidents',1);
    }
}
