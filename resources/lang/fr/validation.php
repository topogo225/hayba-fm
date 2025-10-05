<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Messages de validation
    |--------------------------------------------------------------------------
    */

    'required' => 'Le champ :attribute est obligatoire.',
    'email' => "L'adresse e-mail doit être valide.",
    'max' => [
        'string' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
    ],
    'min' => [
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
    ],
    'unique' => 'Cette valeur du champ :attribute existe déjà.',
    'date' => 'Le champ :attribute doit être une date valide.',

    /*
    |--------------------------------------------------------------------------
    | Attributs
    |--------------------------------------------------------------------------
    | Permet de renommer les champs dans les messages d'erreur
    */
    'attributes' => [
        'nom' => 'Nom',
        'prenom' => 'Prénom',
        'email' => 'Adresse e-mail',
        'password' => 'Mot de passe',
        'telephone' => 'Téléphone',
        'genre' => 'Genre',
        'localite' => 'Localité',
        'statut' => 'Statut',
        'date_naissance' => 'Date de naissance',
        'profession' => 'Profession',
    ],

];
