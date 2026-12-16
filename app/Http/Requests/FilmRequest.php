<?php

namespace App\Http\Requests;

use App\Models\Distributeur;
use App\Models\Genre;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilmRequest extends FormRequest
{
    /** @return array<string, list<string|object>> */
    public function rules(): array
    {
        return [
            'titre' => ['bail', 'required', 'string', 'max:255'],
            'resum' => ['nullable', 'string', 'max:255'],
            'duree_minutes' => ['nullable', 'integer', 'between:1,2147483647'],
            'annee_production' => ['nullable', 'integer', 'between:-2147483648,2147483647'],
            'date_debut_affiche' => ['bail', 'nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'date_fin_affiche' => ['bail', 'nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'id_genre' => ['bail', 'nullable', 'integer', Rule::exists(Genre::class, 'id_genre')],
            'id_distributeur' => ['bail', 'nullable', 'integer', Rule::exists(Distributeur::class, 'id_distributeur')],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.string' => 'Le titre doit être du texte.',
            'titre.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'resum.string' => 'Le résumé doit être du texte.',
            'resum.max' => 'Le résumé ne doit pas dépasser 255 caractères.',
            'duree_minutes.between' => 'La durée doit être comprise entre 1 et 2 147 483 647 minutes.',
            'annee_production.between' => 'L’année de production dépasse les limites autorisées.',
            'integer' => 'Saisissez un nombre entier.',
            'date_format' => 'Saisissez une date valide.',
            'after_or_equal' => 'L’année doit être comprise entre 1000 et 9999.',
            'id_genre.exists' => 'Le genre sélectionné est introuvable.',
            'id_distributeur.exists' => 'Le distributeur sélectionné est introuvable.',
        ];
    }
}
