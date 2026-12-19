<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('incidents',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->string('title',120);$t->text('description');$t->string('address',200);$t->string('category');$t->string('priority');$t->string('status')->default('nouveau');$t->string('photo_path')->nullable();$t->timestamps();$t->index(['status','priority']);}); }
 public function down(): void { Schema::dropIfExists('incidents'); }
};
