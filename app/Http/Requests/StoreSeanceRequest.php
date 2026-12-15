<?php

namespace App\Http\Requests;

use App\Models\Employe;
use App\Models\Film;
use App\Models\Fonction;
use App\Models\Seance;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSeanceRequest extends FormRequest
{
    /** @return array<string, array<int, string|object>> */
    public function rules(): array
    {
        $rules = [
            'film_id' => ['bail', 'required', 'integer', Rule::exists(Film::class, 'id')],
            'date' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'heure' => ['bail', 'required', 'date_format:H:i'],
            'salle' => ['bail', 'required', 'string', 'max:255'],
        ];

        foreach (Seance::POSTES as $champ => $fonction) {
            $autres = array_diff(array_keys(Seance::POSTES), [$champ]);
            $rules[$champ] = [
                'bail', 'required', 'integer',
                'different:'.implode(',', $autres),
                Rule::exists(Employe::class, 'id')->where(
                    fn (Builder $query) => $query->whereIn('fonction_id', Fonction::select('id')->where('nom', $fonction))
                ),
            ];
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => 'Ce champ est obligatoire.',
            'integer' => 'Sélectionnez une valeur valide.',
            'film_id.exists' => 'Le film sélectionné est introuvable.',
            'exists' => 'Sélectionnez une personne qui occupe ce poste.',
            'different' => 'Chaque poste doit être occupé par une personne différente.',
            'date.date_format' => 'Saisissez une date valide.',
            'date.after_or_equal' => 'L’année doit être comprise entre 1000 et 9999.',
            'heure.date_format' => 'Saisissez une heure valide au format HH:MM.',
            'salle.string' => 'Le nom de la salle doit être du texte.',
            'salle.max' => 'Le nom de la salle ne doit pas dépasser 255 caractères.',
        ];
    }
}
