<?php

return [
    // Modo demonstração: acesso rápido ao painel, sem upload, sem e-mail real
    // e com contas protegidas contra alteração.
    'demo' => (bool) env('DEMO_MODE', false),

    'description' => 'Receitas, restaurantes e histórias da comida brasileira, contadas por quem cozinha.',

    // Ilustrações que podem ser usadas como capa no lugar de uma foto.
    'dishes' => [
        'moqueca' => 'Panela de barro com moqueca, pimentões e coentro',
        'baiao-de-dois' => 'Tigela amarela com arroz, feijão e queijo coalho',
        'pao-de-queijo' => 'Prato esmaltado com sete pães de queijo',
        'bolo-de-milho' => 'Bolo de milho em formato de coroa, com uma fatia cortada',
        'pudim' => 'Pudim de leite com calda de caramelo',
        'salada-de-beterraba' => 'Salada com rodelas de beterraba, laranja e folhas',
        'prato-feito' => 'Prato feito com arroz, feijão, bife e ovo frito',
        'boteco' => 'Tábua com bolinhos fritos, limão, pimenta e um chope',
        'peixe-na-folha' => 'Peixe assado sobre folha de bananeira, com limão',
        'coentro-e-sabao' => 'Maço de coentro ao lado de um sabonete, com bolhas',
        'farinhas' => 'Três potes com farinhas de mandioca de cores diferentes',
        'cafe' => 'Xícara de café coado com grãos no pires',
    ],

    // Toalhas: cor de fundo e padrão atrás do prato.
    'cloths' => ['verde' => 'Xadrez verde', 'rosa' => 'Rosa de bolinhas', 'amarela' => 'Amarela listrada', 'azul' => 'Xadrez azul'],

    'avatars' => ['pimenta' => 'Pimenta', 'limao' => 'Limão', 'quiabo' => 'Quiabo', 'cebola' => 'Cebola roxa', 'ovo' => 'Ovo frito', 'coentro' => 'Coentro'],
];
