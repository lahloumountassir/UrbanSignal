<?php
return [
 'categories' => ['voirie'=>'Voirie et chaussée','eclairage'=>'Éclairage public','dechets'=>'Déchets et propreté','eau'=>'Eau et assainissement','autre'=>'Autre incident'],
 'priorities' => ['faible'=>'Faible','normale'=>'Normale','haute'=>'Haute'],
 'statuses' => ['nouveau'=>'Nouveau','en_cours'=>'En cours','resolu'=>'Résolu'],
 'ai_driver' => env('AI_DRIVER','local'),
 'openai_key' => env('OPENAI_API_KEY'),
 'openai_model' => env('OPENAI_MODEL'),
];
