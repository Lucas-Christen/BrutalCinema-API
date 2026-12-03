<?php

/*
 * Mensagens de validação em português, para as regras usadas pela API.
 * Regras não listadas aqui usam o texto padrão do Laravel, em inglês.
 */
return [
    'after' => 'O campo :attribute deve ser uma data posterior a :date.',
    'array' => 'O campo :attribute deve ser uma lista.',
    'between' => [
        'numeric' => 'O campo :attribute deve estar entre :min e :max.',
        'string' => 'O campo :attribute deve ter entre :min e :max caracteres.',
    ],
    'boolean' => 'O campo :attribute deve ser verdadeiro ou falso.',
    'confirmed' => 'A confirmação do campo :attribute não confere.',
    'date_format' => 'O campo :attribute deve estar no formato :format.',
    'digits' => 'O campo :attribute deve ter :digits dígitos.',
    'distinct' => 'O campo :attribute tem um valor repetido.',
    'email' => 'O campo :attribute deve ser um e-mail válido.',
    'exists' => 'O valor informado em :attribute não existe ou está inativo.',
    'in' => 'O valor informado em :attribute é inválido.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'max' => [
        'array' => 'O campo :attribute não pode ter mais de :max itens.',
        'numeric' => 'O campo :attribute não pode ser maior que :max.',
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
    ],
    'min' => [
        'array' => 'O campo :attribute deve ter pelo menos :min item.',
        'numeric' => 'O campo :attribute deve ser no mínimo :min.',
        'string' => 'O campo :attribute deve ter pelo menos :min caracteres.',
    ],
    'numeric' => 'O campo :attribute deve ser um número.',
    'regex' => 'O formato do campo :attribute é inválido.',
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser um texto.',
    'unique' => 'O valor informado em :attribute já está em uso.',

    'attributes' => [
        'name' => 'nome',
        'email' => 'e-mail',
        'password' => 'senha',
        'titulo' => 'título',
        'sinopse' => 'sinopse',
        'duracao_min' => 'duração',
        'classificacao' => 'classificação',
        'genero' => 'gênero',
        'ano_lancamento' => 'ano de lançamento',
        'nome' => 'nome',
        'fileiras' => 'fileiras',
        'assentos_por_fileira' => 'assentos por fileira',
        'tipo' => 'tipo',
        'filme_id' => 'filme',
        'sala_id' => 'sala',
        'inicio' => 'início',
        'preco' => 'preço',
        'idioma' => 'idioma',
        'sessao_id' => 'sessão',
        'assentos' => 'assentos',
        'assentos.*' => 'assento',
        'cpf_cliente' => 'CPF',
        'nome_cliente' => 'nome do cliente',
    ],
];
