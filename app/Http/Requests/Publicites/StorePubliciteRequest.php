<?php

namespace App\Http\Requests\Publicites;

use Illuminate\Foundation\Http\FormRequest;

class StorePubliciteRequest extends FormRequest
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
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'titre'          => ['required', 'string', 'max:255'],
            'description'    => ['required', 'string'],
            'fichier'        => ['required', 'file', 'mimes:jpg,jpeg,png,mp4,avi,pdf', 'max:10240'],
            'date_debut'     => ['required', 'date'],
            'date_fin'       => ['required', 'date', 'after_or_equal:date_debut'],
        ];
    }

    public function messages(): array
    {
        return [
            'partenaire_id.required' => 'Le partenaire est obligatoire.',
            'partenaire_id.exists'   => 'Le partenaire sélectionné est invalide.',
            'titre.required'         => 'Le titre de la publicité est obligatoire.',
            'titre.max'              => 'Le titre ne doit pas dépasser 255 caractères.',
            'description.required'   => 'La description est obligatoire.',
            'fichier.required'       => 'Le fichier est obligatoire.',
            'fichier.mimes'          => 'Formats autorisés : jpg, jpeg, png.',
            'fichier.max'            => 'Le fichier ne doit pas dépasser 10 Mo.',
            'date_debut.required'    => 'La date de début est obligatoire.',
            'date_fin.required'      => 'La date de fin est obligatoire.',
            'date_fin.after_or_equal'=> 'La date de fin doit être après ou égale à la date de début.',
        ];
    }

    public function data(): array
    {
        return $this->validated();
    }
}
