<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('status_updates',function(Blueprint $t){$t->id();$t->foreignId('incident_id')->constrained()->cascadeOnDelete();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->string('old_status')->nullable();$t->string('new_status');$t->text('note')->nullable();$t->timestamps();}); }
 public function down(): void { Schema::dropIfExists('status_updates'); }
};
