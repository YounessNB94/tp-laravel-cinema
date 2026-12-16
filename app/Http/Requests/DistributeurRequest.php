<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DistributeurRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'nom' => ['bail', 'required', 'string', 'max:255'],
            'telephone' => ['bail', 'required', 'string', 'max:255'],
            'adresse' => ['bail', 'nullable', 'string', 'max:255'],
            'cpostal' => ['bail', 'nullable', 'string', 'max:255'],
            'ville' => ['bail', 'nullable', 'string', 'max:255'],
            'pays' => ['bail', 'nullable', 'string', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du distributeur est obligatoire.',
            'nom.string' => 'Le nom du distributeur doit être du texte.',
            'nom.max' => 'Le nom du distributeur ne doit pas dépasser 255 caractères.',
            'telephone.required' => 'Le téléphone est obligatoire.',
            'string' => 'Ce champ doit être du texte.',
            'max' => 'Ce champ ne doit pas dépasser 255 caractères.',
        ];
    }
}
