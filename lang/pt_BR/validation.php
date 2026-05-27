<?php

return [

    'required' => 'O campo :attribute é obrigatório.',
    'email' => 'O campo :attribute deve ser um endereço de e-mail válido.',
    'unique' => 'O campo :attribute já está em uso.',
    'string' => 'O campo :attribute deve ser um texto.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'date' => 'O campo :attribute deve ser uma data válida.',
    'exists' => 'O :attribute selecionado é inválido.',
    'size' => [
        'string' => 'O campo :attribute deve possuir :size caracteres.',
    ],
    'min' => [
        'string' => 'O campo :attribute deve ter pelo menos :min caracteres.',
    ],
    'max' => [
        'string' => 'O campo :attribute não pode ter mais que :max caracteres.',
    ],
    'after_or_equal' => 'O campo :attribute deve ser uma data igual ou posterior a :date.',

    'attributes' => [
        'idJogo' => 'identificador do jogo',
        'palavra' => 'palavra',
    ],

];
