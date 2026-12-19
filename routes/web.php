<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\AssistantController;
use Illuminate\Support\Facades\Route;
Route::get('/',fn()=>auth()->check()?redirect()->route('dashboard'):view('welcome'))->name('home');
Route::middleware('guest')->group(function(){
 Route::get('/connexion',[AuthController::class,'loginForm'])->name('login');
 Route::post('/connexion',[AuthController::class,'login'])->middleware('throttle:8,1')->name('login.submit');
 Route::get('/inscription',[AuthController::class,'registerForm'])->name('register');
 Route::post('/inscription',[AuthController::class,'register'])->middleware('throttle:5,1')->name('register.submit');
});
Route::middleware('auth')->group(function(){
 Route::post('/deconnexion',[AuthController::class,'logout'])->name('logout');
 Route::get('/tableau-de-bord',[IncidentController::class,'index'])->name('dashboard');
 Route::get('/incidents/nouveau',[IncidentController::class,'create'])->name('incidents.create');
 Route::post('/incidents',[IncidentController::class,'store'])->middleware('throttle:15,1')->name('incidents.store');
 Route::get('/incidents/{incident}',[IncidentController::class,'show'])->whereNumber('incident')->name('incidents.show');
 Route::get('/incidents/{incident}/photo',[IncidentController::class,'photo'])->whereNumber('incident')->name('incidents.photo');
 Route::controller(IncidentController::class)->prefix('incidents/{incident}')->name('incidents.')->group(function () {
     Route::get('modifier', 'edit')->name('edit');
     Route::put('/', 'update')->name('update');
     Route::get('supprimer', 'confirmDelete')->name('confirm');
     Route::delete('/', 'destroy')->name('destroy');
 });
 Route::post('/assistant',[AssistantController::class,'__invoke'])->middleware('throttle:10,1')->name('assistant.suggest');
 Route::patch('/admin/incidents/{incident}/statut',[IncidentController::class,'updateStatus'])->middleware('admin')->whereNumber('incident')->name('incidents.status');
});
