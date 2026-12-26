{{--
    Seletor de idioma (PT | EN) para a barra de navegacao.
    Leva para o mesmo conteudo na outra lingua; se a pagina atual nao tem
    versao em ingles, o link EN vai para a pagina inicial em ingles.
--}}
@php
    $switchAlt = \App\Support\Locale::alternates();
    $switchQuery = $switchAlt['query'] ? '?' . $switchAlt['query'] : '';
    $switchCurrent = \App\Support\Locale::current();
    $switchLinks = [
        'pt' => $switchAlt['pt'] . $switchQuery,
        'en' => $switchAlt['en'] ? $switchAlt['en'] . $switchQuery : url('/en'),
    ];
@endphp
<li class="nav-item d-flex align-items-center language-switcher" role="group" aria-label="{{ __('Idioma') }}">
    @foreach ($switchLinks as $code => $href)
        @if (! $loop->first)<span class="text-muted" aria-hidden="true">|</span>@endif
        <a class="nav-link px-2 {{ $code === $switchCurrent ? 'fw-bold' : '' }}"
           href="{{ $href }}" hreflang="{{ $code }}" lang="{{ $code }}" rel="alternate"
           @if ($code === $switchCurrent) aria-current="true" @endif
           title="{{ config('locales.supported.' . $code . '.label') }}">{{ config('locales.supported.' . $code . '.short') }}</a>
    @endforeach
</li>
