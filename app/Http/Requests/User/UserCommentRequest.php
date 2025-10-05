<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UserCommentRequest extends FormRequest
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
            'comment' => ['required', 'string', 'min:2']
        ];
    }

    public function messages (): array
    {
        return [
            'comment.required' => 'le champ est obligatoire.',
            'comment.string' => 'le commentaire souhaité doit être une chaîne',
            'comment.min' => 'le commentaire doit être d\'au moins 5 caractères'
        ];
    }
}
