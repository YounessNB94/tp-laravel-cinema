<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenreRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'nom' => ['bail', 'required', 'string', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du genre est obligatoire.',
            'nom.string' => 'Le nom du genre doit être du texte.',
            'nom.max' => 'Le nom du genre ne doit pas dépasser 255 caractères.',
        ];
    }
}
