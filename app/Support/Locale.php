<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Ajudas para o site em varias linguas (ver config/locales.php).
 */
class Locale
{
    /** Codigo da lingua do pedido actual: "pt" ou "en". */
    public static function current(): string
    {
        $locale = app()->getLocale();

        return array_key_exists($locale, config('locales.supported')) ? $locale : config('locales.default');
    }

    public static function isDefault(): bool
    {
        return self::current() === config('locales.default');
    }

    /** Valor para <html lang="">. */
    public static function html(?string $locale = null): string
    {
        return config('locales.supported.' . ($locale ?? self::current()) . '.html', 'pt-PT');
    }

    /** Valor para og:locale. */
    public static function og(?string $locale = null): string
    {
        return config('locales.supported.' . ($locale ?? self::current()) . '.og', 'pt_PT');
    }

    /** O caminho (sem a query) tem versao na lingua que nao e a por omissao? */
    public static function isTranslated(string $path): bool
    {
        $path = '/' . ltrim((string) (parse_url($path, PHP_URL_PATH) ?? '/'), '/');

        if ($path === '/') {
            return true;
        }

        foreach (config('locales.translated') as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                return true;
            }
        }

        return false;
    }

    /**
     * URL absoluto para um caminho interno, na lingua do pedido: em ingles
     * leva o prefixo "/en" quando o caminho tem versao em ingles.
     */
    public static function url(string $path = '/'): string
    {
        $path = '/' . ltrim($path, '/');

        // Paginas que ja tinham uma versao propria em ingles (ex.: ferramentas).
        if (self::current() === 'en' && isset(config('locales.extra_alternates')[$path])) {
            return url(config('locales.extra_alternates')[$path]);
        }

        if (! self::isDefault() && self::isTranslated($path)) {
            $prefix = '/' . config('locales.supported.' . self::current() . '.prefix');
            $path = $prefix . ($path === '/' ? '' : $path);
        }

        return url($path);
    }

    /** route() para as rotas que existem nas duas linguas (as de ingles chamam-se "en.<nome>"). */
    public static function route(string $name, array $parameters = []): string
    {
        return route(self::isDefault() ? $name : self::current() . '.' . $name, $parameters);
    }

    /**
     * O mesmo endereco nas duas linguas, para o seletor de idioma e para as
     * tags hreflang. "en" e null quando a pagina atual nao tem versao em
     * ingles. "query" e a query string do pedido (para o seletor).
     */
    public static function alternates(?Request $request = null): array
    {
        $request = $request ?: request();
        $path = '/' . ltrim($request->path(), '/');

        $prefix = '/' . config('locales.supported.en.prefix');
        $isEn = $path === $prefix || str_starts_with($path, $prefix . '/');
        $ptPath = $isEn ? '/' . ltrim(substr($path, strlen($prefix)), '/') : $path;

        $enPath = null;
        if (self::isTranslated($ptPath)) {
            $enPath = $prefix . ($ptPath === '/' ? '' : $ptPath);
        } elseif (isset(config('locales.extra_alternates')[$ptPath])) {
            $enPath = config('locales.extra_alternates')[$ptPath];
        }

        return [
            'pt' => url($ptPath),
            'en' => $enPath ? url($enPath) : null,
            'query' => $request->getQueryString(),
        ];
    }
}
