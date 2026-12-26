@extends('template.app')
@section('title', __('Início'))
@section('description', __('É uma plataforma que reúne oportunidades de emprego no solo angolano, tendo como fonte principal o "Jornal de Angola", criada aos 5 de Dezembro de 2018, a Empregos Yoyota tem ajudado muita gente a encontrar empregos no solo angolano'))
@section('canonical_link', lurl('/'))
@section('head-scripts')
<script type="application/ld+json" class="yoast-schema-graph">
        {
            "@context": "https://schema.org",
            "@graph": [
                {
                "@type": "WebPage",
                "@id": "{{ rtrim(lurl('/'), '/') }}/",
                "url": "{{ rtrim(lurl('/'), '/') }}/",
                "name": "Empregos Yoyota",
                "isPartOf": {
                    "@id": "https://empregosyoyota.net/#website"
                },
                "about": {
                    "@id": "https://empregosyoyota.net/#organization"
                },
                "primaryImageOfPage": {
                    "@id": "https://empregosyoyota.net/#primaryimage"
                },
                "image": {
                    "@id": "https://empregosyoyota.net/#primaryimage"
                },
                "thumbnailUrl": "https://empregosyoyota.net/storage/images/logo-full.jpg",
                "datePublished": "2021-06-05T18:42:05+00:00",
                "dateModified": "2023-03-18T05:03:34+00:00",
                "description": {!! json_encode(__('Empregos Yoyota é um site Angolano de vagas que promove o contato direto entre quem está a procura de uma vaga de emprego, estágio ou bolsa de estudo, e quem está a contratar.'), JSON_UNESCAPED_UNICODE) !!},
                "breadcrumb": {
                    "@id": "https://empregosyoyota.net/#breadcrumb"
                },
                "inLanguage": "{{ \App\Support\Locale::html() }}",
                "potentialAction": [
                    {
                    "@type": "ReadAction",
                    "target": [
                        "https://empregosyoyota.net/"
                    ]
                    }
                ]
                },
                {
                "@type": "ImageObject",
                "inLanguage": "{{ \App\Support\Locale::html() }}",
                "@id": "https://empregosyoyota.net/#primaryimage",
                "url": "https://empregosyoyota.net/storage/images/logo-full.jpg",
                "contentUrl": "https://empregosyoyota.net/storage/images/logo-full.jpg",
                "width": 290,
                "height": 290
                },
                {
                "@type": "BreadcrumbList",
                "@id": "https://empregosyoyota.net/#breadcrumb",
                "itemListElement": [
                    {
                    "@type": "ListItem",
                    "position": 1,
                    "name": {!! json_encode(__('Início'), JSON_UNESCAPED_UNICODE) !!}
                    }
                ]
                },
                {
                "@type": "WebSite",
                "@id": "https://empregosyoyota.net/#website",
                "url": "https://empregosyoyota.net/",
                "name": "Empregos Yoyota",
                "description": {!! json_encode(__('Vagas de emprego estagio e bolsas de estudo'), JSON_UNESCAPED_UNICODE) !!},
                "publisher": {
                    "@id": "https://empregosyoyota.net/#organization"
                },
                "potentialAction": [
                    {
                    "@type": "SearchAction",
                    "target": {
                        "@type": "EntryPoint",
                        "urlTemplate": "{{ lurl('/pesquisar') }}?query={search_term_string}"
                    },
                    "query-input": "required name=search_term_string"
                    }
                ],
                "inLanguage": "{{ \App\Support\Locale::html() }}"
                },
                {
                "@type": "Organization",
                "@id": "https://empregosyoyota.net/#organization",
                "name": "Empregos Yoyota",
                "url": "https://empregosyoyota.net/",
                "logo": {
                    "@type": "ImageObject",
                    "inLanguage": "{{ \App\Support\Locale::html() }}",
                    "@id": "https://empregosyoyota.net/#/schema/logo/image/",
                    "url": "https://empregosyoyota.net/storage/images/logo-full.jpg",
                    "contentUrl": "https://empregosyoyota.net/storage/images/logo-full.jpg",
                    "width": 512,
                    "height": 512,
                    "caption": "Empregos Yoyota"
                },
                "image": {
                    "@id": "https://empregosyoyota.net/#/schema/logo/image/"
                },
                "sameAs": [
                    "https://web.facebook.com/empregosyoyota"
                ]
                }
            ]
        }

    </script>
@endsection
@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="hero-title">
                        {!! __('A tua carreira<br>começa <span class="highlight">agora</span>') !!}
                    </h1>

                    <p class="hero-subtitle">
                        {{ __('Aqui você encontra o seu emprego ideal') }}
                    </p>

                    <div class="search-container">
                        <form action="{{ lroute('search') }}" method="GET" class="hero-search-form">
                            <div class="search-field">
                                <i class="bi bi-search"></i>
                                <input type="search" class="search-input" placeholder="{{ __('Cargo, empresa ou competências') }}" name="query"/>
                            </div>
                            <div class="search-divider"></div>
                            <div class="search-field">
                                <i class="bi bi-geo-alt"></i>
                                <input type="text" class="search-input" placeholder="{{ __('Cidade ou Província') }}" name="location"/>
                            </div>
                            <button type="submit" class="btn search-btn">{{ __('Pesquisar Vagas') }}</button>
                        </form>
                    </div>

                    <div class="trending-tags">
                        <span class="trending-label">{{ __('Tendências:') }}</span>
                        <a href="{{ lurl('/pesquisar?query=Tecnologia') }}" class="trending-tag">{{ __('Tecnologia') }}</a>
                        <a href="{{ lurl('/pesquisar?query=Vendas') }}" class="trending-tag">{{ __('Vendas') }}</a>
                        <a href="{{ lurl('/pesquisar?query=Construção') }}" class="trending-tag">{{ __('Construção') }}</a>
                        <a href="{{ lurl('/pesquisar?query=Administração') }}" class="trending-tag">{{ __('Administração') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--OPORTUNIDADES-->
    <section class="mt-5 mb-5">
        <div class="container">
            <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-dots" aria-hidden="true">. . .</div>
                <h2 class="section-heading text-uppercase">{{ __('Oportunidades') }}</h2>
                <p class="section-subheading text-muted">{{ __('Vagas de emprego recentemente publicadas') }}</p>
            </div>
            </div>
            <div class="row">
                <div class="col-md-12 p-0 ml-3 mr-3">
                    <div class="job-list">
                        @foreach($jobs as $job)

                            <a href="{{ lurl('/empregos/' . $job['slug']) }}" class="job-card-item">
                                <div class="job-card-icon">
                                    <i class="bi bi-briefcase"></i>
                                </div>
                                <div class="job-card-body">
                                    <h3 class="job-card-title">{{ $job['title'] }}</h3>
                                    <div class="job-card-meta">
                                        <span><i class="bi bi-building"></i> {{ $job['company'] }}</span>
                                        <span><i class="bi bi-geo-alt"></i> {{ $job['province'] }}</span>
                                        <span><i class="bi bi-calendar3"></i> {{ date_format(new DateTime($job['created_at']), 'd-m-Y') }}</span>
                                    </div>
                                </div>
                                <div class="job-card-arrow">
                                    <i class="bi bi-arrow-right"></i>
                                </div>
                            </a>

                        @endforeach
                    </div>
					<center><a href="{{ lurl('/empregos') }}" class="btn btn-lg btn-block btn-dark mt-4">{{ __('Ver mais empregos...') }}</a></center>
                </div>
            </div>
        </div>
    </section>
        
    <!-- Vagas por País -->
    <section class="mt-5 mb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="section-dots" aria-hidden="true">. . .</div>
                    <h2 class="section-heading text-uppercase">{{ __('Vagas por País') }}</h2>
                    <p class="section-subheading text-muted">{{ __('Encontre oportunidades de emprego no seu país') }}</p>
                </div>
            </div>
            <div class="row justify-content-center mt-4">
                <div class="col-md-4 col-sm-6 mb-4">
                    <a href="{{ lurl('/ao/empregos') }}" class="text-decoration-none">
                        <div class="card h-100 text-center shadow-sm border-0" style="border-radius: 12px; transition: transform .2s;">
                            <div class="card-body py-4">
                                <img src="{{ asset('assets/images/flags/ao.svg') }}" alt="{{ __('Bandeira de Angola') }}" width="64" height="64" class="mb-3 rounded-circle" loading="lazy">
                                <h3 class="card-title fw-bold mb-1 h5">{{ __('Angola') }}</h3>
                                <p class="card-text text-muted small">{{ __('Vagas de emprego em Angola') }}</p>
                                <span class="btn btn-dark btn-sm mt-2">{{ __('Ver vagas') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6 mb-4">
                    <a href="{{ lurl('/br/empregos') }}" class="text-decoration-none">
                        <div class="card h-100 text-center shadow-sm border-0" style="border-radius: 12px; transition: transform .2s;">
                            <div class="card-body py-4">
                                <img src="{{ asset('assets/images/flags/br.svg') }}" alt="{{ __('Bandeira do Brasil') }}" width="64" height="64" class="mb-3 rounded-circle" loading="lazy">
                                <h3 class="card-title fw-bold mb-1 h5">{{ __('Brasil') }}</h3>
                                <p class="card-text text-muted small">{{ __('Vagas de emprego no Brasil') }}</p>
                                <span class="btn btn-dark btn-sm mt-2">{{ __('Ver vagas') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6 mb-4">
                    <a href="{{ lurl('/mz/empregos') }}" class="text-decoration-none">
                        <div class="card h-100 text-center shadow-sm border-0" style="border-radius: 12px; transition: transform .2s;">
                            <div class="card-body py-4">
                                <img src="{{ asset('assets/images/flags/mz.svg') }}" alt="{{ __('Bandeira de Moçambique') }}" width="64" height="64" class="mb-3 rounded-circle" loading="lazy">
                                <h3 class="card-title fw-bold mb-1 h5">{{ __('Moçambique') }}</h3>
                                <p class="card-text text-muted small">{{ __('Vagas de emprego em Moçambique') }}</p>
                                <span class="btn btn-dark btn-sm mt-2">{{ __('Ver vagas') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6 mb-4">
                    <a href="{{ lurl('/pt/empregos') }}" class="text-decoration-none">
                        <div class="card h-100 text-center shadow-sm border-0" style="border-radius: 12px; transition: transform .2s;">
                            <div class="card-body py-4">
                                <img src="{{ asset('assets/images/flags/pt.svg') }}" alt="{{ __('Bandeira de Portugal') }}" width="64" height="64" class="mb-3 rounded-circle" loading="lazy">
                                <h3 class="card-title fw-bold mb-1 h5">{{ __('Portugal') }}</h3>
                                <p class="card-text text-muted small">{{ __('Vagas de emprego em Portugal') }}</p>
                                <span class="btn btn-dark btn-sm mt-2">{{ __('Ver vagas') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6 mb-4">
                    <a href="{{ lurl('/int/empregos') }}" class="text-decoration-none">
                        <div class="card h-100 text-center shadow-sm border-0" style="border-radius: 12px; transition: transform .2s;">
                            <div class="card-body py-4">
                                <img src="{{ asset('assets/images/flags/int.svg') }}" alt="{{ __('Globo terrestre') }}" width="64" height="64" class="mb-3 rounded-circle" loading="lazy">
                                <h3 class="card-title fw-bold mb-1 h5">{{ __('Internacional / Remoto') }}</h3>
                                <p class="card-text text-muted small">{{ __('Vagas internacionais e de trabalho remoto') }}</p>
                                <span class="btn btn-dark btn-sm mt-2">{{ __('Ver vagas') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Divulgação do App (Google Play) -->
    <section class="app-promo-section mt-5 mb-5">
        <div class="container">
            <div class="row align-items-center g-4 p-4 p-md-5"
                 style="background: linear-gradient(135deg, #1a1a1a 0%, #343a40 100%); border-radius: 16px; color: #fff;">
                <div class="col-lg-8 text-center text-lg-start">
                    <h2 class="fw-bold mb-3" style="color: #fff;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16" class="me-2" style="vertical-align: -4px;" aria-hidden="true">
                            <path d="M14.222 9.374c1.037-.61 1.037-2.137 0-2.748L11.528 5.04 8.32 8l3.207 2.96zm-3.595 2.116L7.583 8.68 1.03 14.73c.201 1.029 1.36 1.61 2.303 1.055zM1 13.396V2.603L6.846 8zM1.03 1.27l6.553 6.05 3.044-2.81L3.333.215C2.39-.341 1.231.24 1.03 1.27"/>
                        </svg>
                        {{ __('Leve a Empregos Yoyota consigo') }}
                    </h2>
                    <p class="mb-0" style="color: rgba(255, 255, 255, 0.85); font-size: 1.1rem;">
                        {{ __('Baixe o nosso aplicativo na Google Play e receba notificações das vagas de emprego mais recentes diretamente no seu telemóvel.') }}
                    </p>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <a href="https://play.google.com/store/apps/details?id=net.empregosyoyota.app"
                       target="_blank" rel="noopener"
                       aria-label="{{ __('Baixar o app Empregos Yoyota na Google Play') }}">
                        <img src="{{ asset('assets/images/GetItOnGooglePlay_Badge_Web_color_Portuguese-Portugal.svg') }}"
                             alt="{{ __('Disponível no Google Play') }}"
                             width="216" height="64"
                             loading="lazy"
                             style="height: 64px; width: auto;">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!--Lei Geral do Trabalho-->
    <section class="labor-law-section mb-5" style="background-color: #f8f8f8; padding: 40px 20px; text-align: center;">
        <div class="container">
            <h2 style="font-size: 28px; color: #333; margin-bottom: 20px;">{{ __('Conheça a Lei Geral do Trabalho Angolana') }}</h2>
            <p style="font-size: 16px; color: #555; max-width: 600px; margin: 0 auto 30px;">
                {{ __('Informe-se sobre os seus direitos e deveres como trabalhador em Angola. A Lei Geral do Trabalho regula as relações laborais, garantindo proteção e equilíbrio no mercado de trabalho. Esteja preparado para a sua carreira!') }}
            </p>
            <a href="{{ lurl('/articles/lei-geral-do-trabalho-lei-no-1223-de-27-de-dezembro') }}" target="_blank" class="btn btn-lg btn-primary">
                {{ __('Consulte a Lei Geral do Trabalho') }}
            </a>
        </div>
    </section>

	
	<!--Artigos-->
    <section class="mt-5 mb-5">
        <div class="container">
			<div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-dots" aria-hidden="true">. . .</div>
                <h2 class="section-heading text-uppercase">{{ __('O Nosso Blog') }}</h2>
                <p class="section-subheading text-muted">{{ __('Fique atento/a aos últimos artigos') }}</p>
            </div>
            </div>
    <div class="blog-grid mt-5">
        @foreach($articles as $article)
            <a href="{{ lurl('/articles/' . $article['slug']) }}" class="blog-card">
                <div class="blog-card-image">
                    <img src="{{ $article['photo_thumb_url'] }}" alt="{{ $article['title'] }}" loading="lazy" decoding="async">
                </div>
                <div class="blog-card-body">
                    <span class="blog-card-date"><i class="bi bi-calendar3"></i> {{ date_format(new DateTime($article['created_at']), 'd-m-Y') }}</span>
                    <h3 class="blog-card-title">{{ $article['title'] }}</h3>
                    <span class="blog-card-more">{{ __('Ler mais') }} <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
        @endforeach
    </div>
    <div class="row">
        <div class="col-md-12 mt-4">
            <center><a href="{{ lurl('/articles') }}" class = "btn btn-lg btn-block btn-dark">{{ __('Ver mais artigos...') }}</a></center>
        </div>
    </div>
</div>
    </section>

    <!--SERVIÇOS-->
    <section id="services" class="mt-5 mb-5">
        <div class="container">
            <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-dots" aria-hidden="true">. . .</div>
                <h2 class="section-heading text-uppercase">{{ __('Serviços') }}</h2>
                <p class="section-subheading text-muted">{{ __('Oferecemos diversos serviços, com soluções inteligentes.') }}</p>
            </div>
            </div>
            <div class="row text-center">
            <div class="col-md-4">
                <span class="service-icon d-inline-flex align-items-center justify-content-center rounded-circle bg-dark text-white mb-3" style="width:80px;height:80px;font-size:2rem;">
                    <i class="bi bi-info-circle"></i>
                </span>
                <h3 class="service-heading">{{ __('Dicas') }}</h3>
                <p class="text-muted">{{ __('Encontre dicas útes de como ter uma boa entrevista') }}</p>
            </div>
            <div class="col-md-4">
                <span class="service-icon d-inline-flex align-items-center justify-content-center rounded-circle bg-dark text-white mb-3" style="width:80px;height:80px;font-size:2rem;">
                    <i class="bi bi-search"></i>
                </span>
                <h3 class="service-heading">{{ __('Encontre Empregos') }}</h3>
                <p class="text-muted">{{ __('Aqui você encontra diversas oportunidades de emprego nas mais diversas categorias') }}</p>
            </div>
            <div class="col-md-4">
                <span class="service-icon d-inline-flex align-items-center justify-content-center rounded-circle bg-dark text-white mb-3" style="width:80px;height:80px;font-size:2rem;">
                    <i class="bi bi-megaphone"></i>
                </span>
                <h3 class="service-heading">{{ __('Faça Publicidade') }}</h3>
                <p class="text-muted">{{ __('Este serviço é mais voltado para aqueles que desejam fazer marketing dos seus negócios, e outros no nosso site, temos planos bem baratos para qualquer um aderir') }}</p>
            </div>
            </div>
        </div>
    </section>
@endsection('content')
