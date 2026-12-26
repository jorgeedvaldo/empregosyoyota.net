<?php

/*
|--------------------------------------------------------------------------
| Pesquisa de vagas (/pesquisar)
|--------------------------------------------------------------------------
|
| "database" (padrao): procura diretamente na tabela de vagas, por isso
|     encontra sempre as vagas mais recentes, sem depender de nenhum indice.
|     Cada palavra do termo tem de aparecer no titulo, na empresa, na
|     provincia ou na descricao (as palavras de ligacao "de", "para"... sao
|     ignoradas). A comparacao ignora maiusculas e, no MySQL com a
|     collation utf8mb4_unicode_ci, tambem os acentos.
|
| "tntsearch": o indice TNTSearch (storage/app/scout). Mantido apenas para
|     comparar; so encontra o que estiver indexado, e um indice
|     desatualizado deixa vagas novas de fora.
|
| Em qualquer dos casos os resultados vem do mais recente para o mais antigo.
|
*/

return [

    'driver' => env('SEARCH_DRIVER', 'database'),

    // Palavras de ligacao que nao ajudam a distinguir vagas (pt + en).
    'stopwords' => [
        'a', 'o', 'as', 'os', 'um', 'uma', 'e', 'de', 'da', 'do', 'das', 'dos',
        'em', 'na', 'no', 'nas', 'nos', 'para', 'por', 'com', 'ao', 'aos',
        'the', 'of', 'and', 'in', 'for', 'to', 'at',
    ],

    // Maximo de palavras consideradas num termo de pesquisa.
    'max_terms' => 6,

];
