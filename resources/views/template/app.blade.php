<!doctype html>
<html lang="{{ \App\Support\Locale::html() }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="icon" href="{{ asset('storage/images/logo-16x16.png') }}" sizes="16x16" />
		<link rel="icon" href="{{ asset('storage/images/logo-32x32.png') }}" sizes="32x32" />
		<link rel="icon" href="{{ asset('storage/images/logo-96x96.png') }}" sizes="96x96" />
		<link rel="apple-touch-icon" href="{{ asset('storage/images/logo-180x180.png') }}" />

        <title>@yield('title') - {{env('APP_NAME')}}</title>
        <meta name="description" content="@yield('description')" />
		<meta name="robots" content="follow, index, max-snippet:-1, max-video-preview:-1, max-image-preview:large"/>

        <!-- Google tag (gtag.js) - GA4 -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-CZKH9CWSVX"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', 'G-CZKH9CWSVX');
        </script>

        <!-- AdSense -->
        @if($adsEnabled ?? true)
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2118765549976668" crossorigin="anonymous"></script>
        @endif

        <!-- Open Graph / Facebook -->
		<meta property="og:type" content="article" />
		<meta property="og:title" content="@yield('title') - {{env('APP_NAME')}}" />
		<meta property="og:url" content="@yield('canonical_link')" />
		<meta property="og:description" content="@yield('description')" />
		<meta property="article:published_time" content="@yield('created_at')" />
		<meta property="article:modified_time" content="@yield('updated_at')" />
		<meta property="og:site_name" content="Empregos Yoyota" />
		<meta property="og:image" content="@yield('url')" />
		<meta property="og:image:width" content="1200" />
		<meta property="og:image:height" content="700" />
		<meta property="og:image:alt" content="Empregos Yoyota" />
		<meta property="og:locale" content="{{ \App\Support\Locale::og() }}" />
		<meta name="author" content="Edivaldo" />
		<meta name="twitter:text:title" content="@yield('title') - {{env('APP_NAME')}}" />
		<meta name="twitter:image" content="@yield('url')" />
		<meta name="twitter:card" content="summary_large_image" />

		<!-- Feed -->
    	<link rel="alternate" type="application/rss+xml" title="Empregos Yoyota &raquo; Feed" href="{{url('/feed')}}" />

		<!-- Canonical Link -->
        <link rel="canonical" href="@yield('canonical_link')"/>

        <!-- Versoes noutras linguas (so nas paginas traduzidas por inteiro) -->
        @unless(View::hasSection('no_hreflang'))
        @php
            $hreflangAlt = \App\Support\Locale::alternates();
        @endphp
        @if($hreflangAlt['en'])
        <link rel="alternate" hreflang="pt-PT" href="{{ $hreflangAlt['pt'] }}" />
        <link rel="alternate" hreflang="en" href="{{ $hreflangAlt['en'] }}" />
        <link rel="alternate" hreflang="x-default" href="{{ $hreflangAlt['pt'] }}" />
        @endif
        @endunless

        <!-- Preconnect to font origins -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

        <!-- Site CSS (inlined: includes Bootstrap fallbacks for instant render) -->
        <style>{!! @file_get_contents(public_path('assets/css/style.css')) !!}</style>

        <!-- Bootstrap CSS (async: fallbacks above cover initial render) -->
        <link rel="preload" as="style" href="{{ asset('assets/css/bootstrap.min.css') }}" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"></noscript>

        <!-- Non-critical CSS (deferred: fonts and decorative icons) -->
        <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;900&display=swap" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;900&display=swap" rel="stylesheet"></noscript>

        <link rel="preload" as="style" href="{{ asset('assets/css/icons.css') }}?v={{ @filemtime(public_path('assets/css/icons.css')) ?: '1' }}" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet"></noscript>

			@yield('head-scripts')
    </head>

    <body>
        <div id="app">
            <!-- Header -->
            <header class="navbar navbar-expand-lg navbar-light" role="banner">
                <div class="container">
                    <a class="navbar-brand" href="{{ lurl('/') }}">
                        <span class="empregos">EMPREGOS</span><span class="yoyota">YOYOTA</span>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="{{ __('Abrir menu de navegação') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <nav class="collapse navbar-collapse justify-content-end" id="navbarNav" aria-label="{{ __('Navegação principal') }}">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ lurl('/') }}"><i class="bi bi-house me-1" aria-hidden="true"></i>{{ __('Início') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ lurl('/about') }}"><i class="bi bi-info-circle me-1" aria-hidden="true"></i>{{ __('Sobre') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ lurl('/empregos') }}">{{ __('Oportunidades') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ lurl('/articles') }}"><i class="bi bi-journal-text me-1" aria-hidden="true"></i>{{ __('Blog') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ lurl('/dashboard') }}"><i class="bi bi-tools me-1" aria-hidden="true"></i>{{ __('Ferramentas') }}</a>
                            </li>
                            @include('partials.lang-switcher')
                        </ul>
                    </nav>
                </div>
            </header>

            <main id="main-content">
                @yield('content')
            </main>

            <footer class="footer" role="contentinfo">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 mb-4">
                            <a href="{{ lurl('/') }}" class="footer-brand"><span class="empregos">EMPREGOS</span><span class="yoyota">YOYOTA</span></a>
                            <p class="footer-description" style="margin-bottom: 0.75rem;">
                                {{ __('Conectamos talentos às melhores oportunidades de emprego em 4 países: Angola, Brasil, Moçambique e Portugal. A plataforma de recrutamento e seleção que cresce com quem procura emprego.') }}
                            </p>
                            <p class="footer-description" style="font-size: 0.8rem;">
                                {{ __('OBS: Não recrutamos ninguém, as vagas divulgadas aqui pertencem às respetivas empresas.') }}
                            </p>
                            <div class="social-links">
                                <a href="https://facebook.com/empregosyoyota" aria-label="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
                                <a href="https://www.linkedin.com/company/empregosyoyota" aria-label="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                                <a href="https://instagram.com/empregosyoyota" aria-label="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a>
                            </div>
                            <a href="https://play.google.com/store/apps/details?id=net.empregosyoyota.app"
                               target="_blank" rel="noopener"
                               class="d-inline-block mt-3"
                               aria-label="{{ __('Baixar o app Empregos Yoyota na Google Play') }}">
                                <img src="{{ asset('assets/images/GetItOnGooglePlay_Badge_Web_color_Portuguese-Portugal.svg') }}"
                                     alt="{{ __('Disponível no Google Play') }}"
                                     width="162" height="48"
                                     loading="lazy"
                                     style="height: 48px; width: auto;">
                            </a>
                        </div>

                        <div class="col-lg-2 col-md-6 mb-4">
                            <div class="footer-section">
                                <h5>{{ __('Navegação') }}</h5>
                                <ul class="footer-links">
                                    <li><a href="{{ lurl('/') }}">{{ __('Início') }}</a></li>
                                    <li><a href="{{ lurl('/about') }}">{{ __('Sobre') }}</a></li>
                                    <li><a href="{{ lurl('/empregos') }}">{{ __('Oportunidades') }}</a></li>
                                    <li><a href="{{ lurl('/articles') }}">{{ __('Blog') }}</a></li>
                                    <li><a href="{{ lurl('/dashboard') }}">{{ __('Ferramentas') }}</a></li>
                                    <li><a href="https://www.procureaqui.net/" target="_blank" rel="noopener noreferrer">Procure Aqui</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-6 mb-4">
                            <div class="footer-section">
                                <h5>{{ __('Vagas por País') }}</h5>
                                @php
                                    $footerCountries = [
                                        ['flag' => 'ao',  'name' => 'Angola',     'landing' => '/vagas-de-emprego-em-angola',     'list' => '/ao/empregos'],
                                        ['flag' => 'br',  'name' => 'Brasil',     'landing' => '/vagas-de-emprego-no-brasil',     'list' => '/br/empregos'],
                                        ['flag' => 'mz',  'name' => 'Moçambique', 'landing' => '/vagas-de-emprego-em-mocambique', 'list' => '/mz/empregos'],
                                        ['flag' => 'pt',  'name' => 'Portugal',   'landing' => '/vagas-de-emprego-em-portugal',   'list' => '/pt/empregos'],
                                        ['flag' => 'int', 'name' => 'Internacional / Remoto', 'landing' => null,                 'list' => '/int/empregos'],
                                    ];
                                @endphp
                                <ul class="footer-links">
                                    @foreach ($footerCountries as $fc)
                                    {{-- Em portugues, as landings de SEO; em ingles, as listagens (as landings so existem em portugues). --}}
                                    <li><a href="{{ \App\Support\Locale::isDefault() && $fc['landing'] ? url($fc['landing']) : lurl($fc['list']) }}"><img src="{{ asset('assets/images/flags/' . $fc['flag'] . '.svg') }}" alt="" width="16" height="16" class="rounded-circle me-1" loading="lazy"> {{ __($fc['name']) }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-6 mb-4">
                            <div class="footer-section">
                                <h5>{{ __('Modelos e Documentos') }}</h5>
                                <ul class="footer-links">
                                    <li><a href="{{ url('/biblioteca-de-documentos-legais') }}">{{ __('Biblioteca de Documentos Legais') }}</a></li>
                                    <li><a href="{{ lurl('/modelos-de-curriculos') }}">{{ __('Modelos de Currículos') }}</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-6 mb-4">
                            <div class="footer-section">
                                <h5>{{ __('Para Empresas') }}</h5>
                                <ul class="footer-links">
                                    <li><a href="mailto:geral@empregosyoyota.net">{{ __('Publicar Vagas') }}</a></li>
                                    <li><a href="#">{{ __('Buscar Candidatos') }}</a></li>
                                    <li><a href="#">{{ __('Recursos para RH') }}</a></li>
                                    <li><a href="#">{{ __('Contato Comercial') }}</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    @php
                        $footerCityGroups = [
                            ['id' => 1, 'label' => 'Vagas por cidade em Angola'],
                            ['id' => 2, 'label' => 'Vagas por cidade no Brasil'],
                            ['id' => 3, 'label' => 'Vagas por cidade em Moçambique'],
                            ['id' => 5, 'label' => 'Vagas por cidade em Portugal'],
                        ];
                    @endphp
                    @if (\App\Support\Locale::isDefault())
                    @foreach ($footerCityGroups as $group)
                        @php
                            $footerCities = array_filter(config('landings'), function ($c) use ($group) {
                                return ($c['type'] ?? null) === 'city' && ($c['country_id'] ?? null) == $group['id'];
                            });
                        @endphp
                        @if (!empty($footerCities))
                        <div class="footer-section mb-4">
                            <h5>{{ $group['label'] }}</h5>
                            <ul class="footer-links footer-cities" style="display:flex; flex-wrap:wrap; gap:.25rem 1.5rem; list-style:none; padding-left:0; margin-bottom:0;">
                                @foreach ($footerCities as $landingCfg)
                                    <li><a href="{{ url($landingCfg['slug']) }}">{{ $landingCfg['name'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    @endforeach
                    @endif

                    <div class="footer-bottom">
                        <div class="footer-bottom-links">
                            <a href="{{ url('/terms') }}">{{ __('Termos de Uso e Política de Privacidade') }}</a>
                            <a href="{{ url('/api-docs') }}">{{ __('API para Programadores') }}</a>
                            <a href="#">{{ __('Cookies') }}</a>
                            <a href="#">{{ __('Suporte') }}</a>
                            <a href="#">{{ __('Contato') }}</a>
                        </div>
                        <p class="copyright">
                            &copy; {{ date('Y') }} Empregos Yoyota. {{ __('Todos os direitos reservados.') }}
                        </p>
                    </div>
                </div>
            </footer>
        </div>
		@yield('footer-scripts')
		<!-- Bootstrap 5 JS Bundle (deferred) -->
        <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
