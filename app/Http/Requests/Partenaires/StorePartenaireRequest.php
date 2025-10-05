<?php

namespace App\Http\Requests\Partenaires;

use Illuminate\Foundation\Http\FormRequest;

class StorePartenaireRequest extends FormRequest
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
        $partenaireId = $this->route('partenaire') ? $this->route('partenaire')->id : null;

        return [
            'nom' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'email' => 'required|email|max:255|unique:partenaires,email,' . $partenaireId,
            'contact' => 'required|string|max:255',
            'site_web' => 'required|url|max:255',
            'reseaux' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'secteur_activite' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:5048',
            'type_partenariat' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'              => "Le nom de l'organisation est obligatoire.",
            'description.required'      => "La description est obligatoire.",
            'email.required'            => "L'email est obligatoire.",
            'email.email'               => "Veuillez saisir un email valide.",
            'email.unique'              => "Partenaires déjà inscrit !",              
            'site_web.url'              => "Le site web doit être une URL valide (ex: https://...).",
            'logo.image'                => "Le logo doit être une image.",
            'logo.mimes'                => "Formats autorisés : jpg, jpeg, png, svg.",
            'logo.max'                  => "Le logo ne doit pas dépasser 5 Mo.",
            'type_partenariat.required' => "Le type de partenariat est obligatoire.",
            'type_partenariat.in'       => "Le type de partenariat choisi est invalide.",
            'date_fin.after_or_equal'   => "La date de fin doit être après ou égale à la date de début.",
        ];
    }
}
