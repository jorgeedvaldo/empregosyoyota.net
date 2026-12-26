<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

/**
 * Define a lingua do pedido a partir do URL: "/en/..." e ingles, o resto do
 * site publico e portugues. Corre como middleware global para que tambem as
 * paginas de erro (404, 503...) saiam na lingua certa.
 *
 * O painel de administracao, a API e o Livewire ficam como estao.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $first = $request->segment(1);

        if ($first === config('locales.supported.en.prefix')) {
            App::setLocale('en');
            Carbon::setLocale('en');
        } elseif (! in_array($first, (array) config('locales.skip'), true)) {
            App::setLocale(config('locales.default'));
        }

        return $next($request);
    }
}
