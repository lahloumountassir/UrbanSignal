<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('urban:admin', function () {
    $name = $this->ask('Nom de l’administrateur');
    $email = $this->ask('Adresse e-mail');
    $password = $this->secret('Mot de passe (12 caractères minimum)');
    $validator = Validator::make(compact('name', 'email', 'password'), [
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:12', 'max:72'],
    ]);
    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) $this->error($message);
        return 1;
    }
    $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
    $user->role = 'admin';
    $user->save();
    $this->info('Administrateur créé.');
    return 0;
})->purpose('Créer un compte administrateur sans identifiants de démonstration');
