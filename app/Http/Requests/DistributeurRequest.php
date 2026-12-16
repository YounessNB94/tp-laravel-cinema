<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class DistributeurRequest extends FormRequest
{
    /** @return array<string, list<string|Closure>> */
    public function rules(): array
    {
        return [
            'nom' => ['bail', 'required', 'string', 'max:255'],
            'description' => [
                'bail', 'nullable', 'string',
                function (string $attribute, string $value, Closure $fail): void {
                    if (strlen($value) > 65535) {
                        $fail('La description ne doit pas dépasser 65 535 octets.');
                    }
                },
            ],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du distributeur est obligatoire.',
            'nom.string' => 'Le nom du distributeur doit être du texte.',
            'nom.max' => 'Le nom du distributeur ne doit pas dépasser 255 caractères.',
            'description.string' => 'La description doit être du texte.',
        ];
    }
}
