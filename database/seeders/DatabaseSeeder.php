<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  if(!app()->environment('local','testing'))throw new \RuntimeException('Données de démonstration réservées au développement.');
  $admin=User::firstOrCreate(['email'=>'admin@urban.test'],['name'=>'Admin Démo','password'=>'AdminDemo2026!']);$admin->forceFill(['role'=>'admin'])->save();
  $citizen=User::firstOrCreate(['email'=>'citoyen@urban.test'],['name'=>'Citoyen Démo','password'=>'CitoyenDemo2026!']);
  foreach([
   ['title'=>'Lampadaire en panne','description'=>'Le lampadaire ne fonctionne plus depuis trois jours.','address'=>'Quartier Démo, Salé','category'=>'eclairage','priority'=>'normale','status'=>'nouveau'],
   ['title'=>'Nid de poule','description'=>'Un trou important gêne la circulation sur la chaussée.','address'=>'Avenue Démo, Rabat','category'=>'voirie','priority'=>'haute','status'=>'en_cours'],
   ['title'=>'Collecte de déchets','description'=>'Des sacs de déchets étaient déposés sur le trottoir.','address'=>'Rue Démo, Salé','category'=>'dechets','priority'=>'faible','status'=>'resolu']
  ] as $data){DB::transaction(function()use($citizen,$admin,$data){$i=$citizen->incidents()->firstOrCreate(['title'=>$data['title']],$data);if(!$i->wasRecentlyCreated)return;$i->updates()->create(['user_id'=>$citizen->id,'new_status'=>'nouveau','note'=>'Donnée fictive de démonstration.']);if($i->status!=='nouveau')$i->updates()->create(['user_id'=>$admin->id,'old_status'=>'nouveau','new_status'=>'en_cours','note'=>'Prise en charge fictive.']);if($i->status==='resolu')$i->updates()->create(['user_id'=>$admin->id,'old_status'=>'en_cours','new_status'=>'resolu','note'=>'Résolution fictive.']);});}
 }
}
