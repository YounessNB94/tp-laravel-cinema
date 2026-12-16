<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

#[Signature('user:create')]
#[Description('Créer un compte pour accéder à l’application cinéma')]
class CreateUser extends Command
{
    public function handle(): int
    {
        $validator = Validator::make([
            'name' => trim((string) $this->ask('Nom')),
            'email' => Str::lower(trim((string) $this->ask('Adresse e-mail'))),
            'password' => $this->secret('Mot de passe', false),
            'password_confirmation' => $this->secret('Confirmez le mot de passe', false),
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['bail', 'required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['bail', 'required', 'string', 'min:8', 'confirmed'],
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'max' => 'Le champ :attribute ne doit pas dépasser 255 caractères.',
            'email.email' => 'Saisissez une adresse e-mail valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
        ], ['name' => 'nom', 'email' => 'adresse e-mail', 'password' => 'mot de passe']);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create($validator->validated());
        $this->info('Compte créé avec succès.');

        return self::SUCCESS;
    }
}
