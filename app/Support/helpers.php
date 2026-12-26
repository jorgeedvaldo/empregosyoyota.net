<?php

use App\Support\Locale;

if (! function_exists('lurl')) {
    /** URL interno na lingua do pedido (em ingles com o prefixo /en quando existe versao em ingles). */
    function lurl(string $path = '/'): string
    {
        return Locale::url($path);
    }
}

if (! function_exists('lroute')) {
    /** route() para as rotas que existem em portugues e em ingles. */
    function lroute(string $name, array $parameters = []): string
    {
        return Locale::route($name, $parameters);
    }
}
