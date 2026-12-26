<?php

// Restaurantes fictícios: nomes, endereços e preços foram inventados para a demonstração.
return [
    [
        'title' => 'O prato feito do Seu Avelino muda todo dia, menos na sexta',
        'author' => 'caio', 'category' => 'Comida de panela', 'tags' => 'prato feito, almoço, barato',
        'dish' => 'prato-feito', 'cloth' => 'amarela', 'days' => 2,
        'excerpt' => 'Doze mesas, cardápio escrito a giz e feijão que recomeça às seis da manhã. Às sextas, ninguém aceita trocar a feijoada.',
        'body' => <<<'MD'
O salão abre às 11h30 e às 11h40 já não tem lugar. Quem chega depois espera na calçada com um café, que é por conta da casa. A fila anda rápido porque o cardápio tem uma linha só: o prato do dia.

## O que chega à mesa

Arroz solto, feijão com caldo grosso, uma carne, um ovo de gema mole e uma salada simples. Na terça, o bife é acebolado. Na quarta, é a vez da carne de panela, que desmancha com o garfo.

## O que poderia ser melhor

O ventilador não vence o verão, e a mesa perto da cozinha é a mais quente. Quem não come carne tem o ovo como única alternativa, e vale avisar logo na entrada.
MD,
        'venue' => ['name' => 'Cantina do Avelino', 'cuisine' => 'Brasileira caseira', 'neighborhood' => 'Vila Jaguara', 'city' => 'São Paulo', 'price_level' => 1, 'hours' => 'Segunda a sexta, das 11h30 às 15h', 'must_order' => "Carne de panela, na quarta\nFeijoada, na sexta\nPudim da casa, se ainda houver"],
    ],
    [
        'title' => 'Bolinho quente e chope gelado na Ladeira do Rosário',
        'author' => 'tomas', 'category' => 'Petiscos', 'tags' => 'boteco, fritura, chope',
        'dish' => 'boteco', 'cloth' => 'rosa', 'days' => 7,
        'excerpt' => 'O bolinho de feijoada só vai para o óleo depois do pedido. Demora dez minutos e vale cada um deles.',
        'body' => <<<'MD'
O bar fica na metade da subida, onde todo mundo para para respirar. As mesas ocupam a calçada em desnível, com um calço de madeira embaixo de cada pé.

## Peça sem pressa

A cozinha tem uma fritadeira e duas pessoas. O bolinho de feijoada chega recheado de couve, com a casca fina, e o de mandioca com carne-seca vem logo atrás. A pimenta da casa, na garrafa sem rótulo, é forte de verdade.

## Quando ir

Na terça e na quarta dá para conversar. No sábado há roda de samba a partir das 17h, e aí o plano é ficar em pé.
MD,
        'venue' => ['name' => 'Bar da Ladeira', 'cuisine' => 'Petiscos de boteco', 'neighborhood' => 'Rosário', 'city' => 'Belo Horizonte', 'price_level' => 2, 'hours' => 'Terça a sábado, das 17h à meia-noite', 'must_order' => "Bolinho de feijoada\nMandioca com carne-seca\nChope claro, em caneca"],
    ],
    [
        'title' => 'Na Maré Mansa, o peixe do dia é mesmo o do dia',
        'author' => 'jandira', 'category' => 'Peixes e frutos do mar', 'tags' => 'peixe, praia, almoço de domingo',
        'dish' => 'peixe-na-folha', 'cloth' => 'verde', 'days' => 14,
        'excerpt' => 'O cardápio depende do barco que voltou de manhã. Quando não há peixe, a cozinha não abre.',
        'body' => <<<'MD'
Não adianta ligar na véspera para reservar robalo. A dona compra na praia, às oito, e escreve no quadro o que conseguiu. Em dois domingos seguidos, encontramos dois cardápios sem nenhum prato em comum.

## Na folha e na brasa

O peixe inteiro vai para a grelha embrulhado em folha de bananeira. A folha segura a umidade e deixa um perfume leve de fumaça. Ele vem com limão, vinagrete e uma farofa de dendê que merece ser pedida em dobro.

## Vá preparado

A última quadra é de areia, e a sombra acaba às 14h. Aceitam cartão, mas o sinal cai com frequência.
MD,
        'venue' => ['name' => 'Maré Mansa', 'cuisine' => 'Peixes na brasa', 'neighborhood' => 'Praia do Coqueiral', 'city' => 'Aracruz', 'price_level' => 3, 'hours' => 'Sexta a domingo, do meio-dia às 17h', 'must_order' => "Peixe do dia na folha de bananeira\nFarofa de dendê\nCaldinho de sururu"],
    ],
];
