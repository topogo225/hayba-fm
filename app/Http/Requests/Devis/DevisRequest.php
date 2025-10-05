<?php

namespace App\Http\Requests\Devis;

use Illuminate\Foundation\Http\FormRequest;

class DevisRequest extends FormRequest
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
            'entreprise' => 'required|string|max:255',
            'nom'        => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'telephone'  => 'required|string|max:20',
            'secteur'    => 'required|string|in:Commerce,Services,Industrie,Technologie,Santé,Éducation,Autre',
            'offre'      => 'required|string|in:Spot radio classique,Sponsoring d\'émission,Campagne digital intégrée,Pack Basic,Pack Pro & entreprise',
            'message'    => 'nullable|string|max:2000',
        ];
    }
}
