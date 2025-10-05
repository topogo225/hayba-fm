<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserSondageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'client_id' => ['required', 'exists:clients,id'],
            'sondage_id' => ['required', 'exists:sondages,id'],
            'choice' => ['required', 'string'],
            'client_id' => [
                Rule::unique('sondage_utilisateurs', 'client_id')->where(function ($query) {
                    return $query->where('sondage_id', $this->sondage_id);
                }),
            ],
        ];
    }

    /**
     * Get custom error messages for validation.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'choice.required' => 'Vous devez sélectionner une option.',
            'sondage_id.required' => 'Le sondage est obligatoire.',
            'sondage_id.exists' => 'Le sondage sélectionné est invalide.',
            'client_id.required' => 'Votre identifiant client est requis.',
            'client_id.unique' => 'Vous avez déjà voté pour ce sondage.',
        ];
    }
}