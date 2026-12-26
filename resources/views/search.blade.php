@extends('template.app')
@section('title', __('Oportunidades de Emprego'))
@section('description', __('É uma plataforma que reúne oportunidades de emprego no solo angolano, tendo como fonte principal o "Jornal de Angola", criada aos 5 de Dezembro de 2018, a Empregos Yoyota tem ajudado muita gente a encontrar empregos no solo angolano'))
@section('canonical_link', lurl('/empregos'))
{{-- O canonical aponta para a listagem: nao anunciar versoes de idioma da pesquisa. --}}
@section('no_hreflang', '1')
@section('content')

<section class="jobs-hero">
    <div class="container">
        <h1 class="jobs-hero-title">
            @if(!empty($query) && !empty($location))
                {!! __('Resultados para :query em :location', ['query' => '&ldquo;' . e($query) . '&rdquo;', 'location' => e($location)]) !!}
            @elseif(!empty($query))
                {!! __('Resultados para :query', ['query' => '&ldquo;' . e($query) . '&rdquo;']) !!}
            @elseif(!empty($location))
                {{ __('Vagas em :location', ['location' => $location]) }}
            @else
                {{ __('Pesquisar Vagas') }}
            @endif
        </h1>
        <p class="jobs-hero-subtitle">{{ __('Encontre as melhores oportunidades de emprego, atualizadas todos os dias.') }}</p>
        <span class="jobs-hero-count"><i class="bi bi-briefcase"></i> {{ __(':count vaga(s) encontrada(s)', ['count' => $jobs->total()]) }}</span>
    </div>
</section>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <form action="{{ lroute('search') }}" method="GET" class="jobs-search-form">
                <input type="search" class="jobs-search-input" placeholder="{{ __('Cargo, empresa ou competências') }}" aria-label="{{ __('Pesquisar') }}" name="query" value="{{ $query }}"/>
                <input type="text" class="jobs-search-input" placeholder="{{ __('Cidade ou Província') }}" aria-label="{{ __('Localização') }}" name="location" value="{{ $location }}"/>
                <button type="submit" class="jobs-search-btn">{{ __('Pesquisar') }}</button>
            </form>

            @if($jobs->count() > 0)
            <div class="job-list">
                @foreach($jobs as $job)

                    <a href="{{ lurl('/empregos/' . $job['slug']) }}" class="job-card-item">
                        <div class="job-card-icon">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <div class="job-card-body">
                            <h5 class="job-card-title">{{ $job['title'] }}</h5>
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
            <div class="mt-4">{{ $jobs->withQueryString()->links() }}</div>
            @else
            <div class="jobs-empty">
                <i class="bi bi-search" style="font-size:2rem;"></i>
                <p class="mt-2 mb-0">
                    @if(!empty($location))
                        @if(!empty($query))
                            {{ __('Nenhuma vaga encontrada para ":query" em ":location".', ['query' => $query, 'location' => $location]) }}
                        @else
                            {{ __('Nenhuma vaga encontrada em ":location".', ['location' => $location]) }}
                        @endif
                    @else
                        {{ __('Nenhuma vaga encontrada para esta pesquisa.') }}
                    @endif
                </p>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="filter-card">
                <div class="filter-card-header">{{ __('Filtrar por Categoria') }}</div>
                <div class="filter-card-body">
                    <a href="{{ lurl('/empregos') }}" class="filter-link">{{ __('Todos') }}</a>
                    @foreach($categories as $item)
                        <a href="{{ lurl('/categories/' . $item['id']) }}" class="filter-link">{{ $item['name'] }}</a>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>
@endsection('content')
