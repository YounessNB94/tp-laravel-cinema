<?php

namespace App\Http\Requests;

use App\Models\Distributeur;
use App\Models\Genre;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilmRequest extends FormRequest
{
    /** @return array<string, list<string|object>> */
    public function rules(): array
    {
        return [
            'titre' => ['bail', 'required', 'string', 'max:255'],
            'synopsis' => [
                'bail', 'required', 'string',
                function (string $attribute, string $value, Closure $fail): void {
                    if (strlen($value) > 65535) {
                        $fail('Le synopsis ne doit pas dépasser 65 535 octets.');
                    }
                },
            ],
            'duree' => ['bail', 'required', 'integer', 'between:1,65535'],
            'date_sortie' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'genre_id' => ['bail', 'required', 'integer', Rule::exists(Genre::class, 'id')],
            'distributeur_id' => ['bail', 'required', 'integer', Rule::exists(Distributeur::class, 'id')],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.string' => 'Le titre doit être du texte.',
            'titre.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'synopsis.required' => 'Le synopsis est obligatoire.',
            'synopsis.string' => 'Le synopsis doit être du texte.',
            'duree.required' => 'La durée est obligatoire.',
            'duree.integer' => 'La durée doit être un nombre entier de minutes.',
            'duree.between' => 'La durée doit être comprise entre 1 et 65 535 minutes.',
            'date_sortie.required' => 'La date de sortie est obligatoire.',
            'date_sortie.date_format' => 'Saisissez une date de sortie valide.',
            'date_sortie.after_or_equal' => 'L’année de sortie doit être comprise entre 1000 et 9999.',
            'genre_id.required' => 'Sélectionnez un genre.',
            'genre_id.integer' => 'Sélectionnez un genre valide.',
            'genre_id.exists' => 'Le genre sélectionné est introuvable.',
            'distributeur_id.required' => 'Sélectionnez un distributeur.',
            'distributeur_id.integer' => 'Sélectionnez un distributeur valide.',
            'distributeur_id.exists' => 'Le distributeur sélectionné est introuvable.',
        ];
    }
}
