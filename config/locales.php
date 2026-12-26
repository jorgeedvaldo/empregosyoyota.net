<?php

/*
|--------------------------------------------------------------------------
| Idiomas do site
|--------------------------------------------------------------------------
|
| A lingua vem do URL: sem prefixo e portugues, "/en/..." e ingles. Nao ha
| sessao nem cookie para isto (as paginas mantem-se cacheaveis e cada lingua
| tem o seu endereco para os motores de pesquisa).
|
| As traducoes ficam em lang/<codigo>.json, com o texto em portugues como
| chave: __('Início') devolve "Home" em ingles e o proprio texto em
| portugues quando nao ha traducao. Para acrescentar uma lingua: entrada
| em "supported", ficheiro lang/<codigo>.json e a lista "translated".
|
*/

return [

    'default' => 'pt',

    'supported' => [
        'pt' => ['label' => 'Português', 'short' => 'PT', 'html' => 'pt-PT', 'og' => 'pt_PT', 'prefix' => null],
        'en' => ['label' => 'English',   'short' => 'EN', 'html' => 'en',    'og' => 'en_US', 'prefix' => 'en'],
    ],

    // Primeiro segmento do URL onde a lingua nao se mexe (painel, API, Livewire...).
    'skip' => ['admin', 'api', 'livewire', 'filament', 'sanctum', 'storage', '_ignition'],

    /*
    | Caminhos que tem versao em ingles (o prefixo "/en" so se aplica a estes).
    | "/" e a pagina inicial. Um caminho vale tambem para tudo o que vem a
    | seguir: "/empregos" inclui "/empregos/<slug>". As landings de SEO, a
    | biblioteca de documentos, os termos, o quiz e a API continuam so em
    | portugues e por isso os links para elas nao levam "/en".
    */
    'translated' => [
        '/about',
        '/empregos',
        '/articles',
        '/categories',
        '/pesquisar',
        '/modelos-de-curriculos',
        '/ao', '/br', '/mz', '/int', '/pt',
    ],

    // Paginas que ja tinham uma versao propria em ingles, com outro endereco.
    'extra_alternates' => [
        '/onlineocr' => '/en/onlineocr',
        '/dashboard' => '/en/dashboard',
    ],

];
