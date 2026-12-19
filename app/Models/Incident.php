<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Incident extends Model {
 public function editableBy(User $user): bool
 {
     return $this->status === 'nouveau' && $this->user_id === $user->id;
 }

 public function deletableBy(User $user): bool
 {
     return $user->isAdmin() || $this->editableBy($user);
 }

 protected $fillable=['title','description','address','category','priority','status','photo_path'];
 public function user(): BelongsTo {return $this->belongsTo(User::class);}
 public function updates(): HasMany {return $this->hasMany(StatusUpdate::class);}
}
