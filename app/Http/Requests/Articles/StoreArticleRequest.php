<?php

namespace App\Http\Requests\Articles;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'required|string',
            'tags' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10048',
            'category' => 'required|string|in:culture,economie,politique,societe,diaspora',
            'status' => 'nullable|string|in:brouillon,publie,archive',
            'publish_date' => 'nullable|date',
            'type_article' => 'nullable|string|in:tribune,analyse,chronique,reportage,breve',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => "Le titre de l'article est obligatoire.",
            'content.required' => "Le contenu de l'article ne peut pas être vide.",
            'category.required' => "Veuillez choisir une catégorie.",
            'image.image' => "Le fichier doit être une image valide.",
            'image.mimes' => "L'image doit être de type jpeg, png, jpg, gif ou webp.",
            'image.max' => "L'image ne doit pas dépasser 10 Mo.",
            'status.in' => "Le statut sélectionné est invalide.",
            'type_article.in' => "Le type d'article sélectionné est invalide.",
        ];

    }
}
