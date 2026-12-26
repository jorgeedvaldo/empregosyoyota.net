{{--
    Divulgação do app Empregos Yoyota (Google Play).
    Card reutilizável para sidebars (ex.: detalhe de emprego).
--}}
<div class="card my-4 border-0 shadow-sm app-promo-card" style="border-radius: 12px; overflow: hidden;">
    <div class="card-body text-center p-4" style="background: linear-gradient(135deg, #1a1a1a 0%, #343a40 100%); color: #fff;">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
            <path d="M14.222 9.374c1.037-.61 1.037-2.137 0-2.748L11.528 5.04 8.32 8l3.207 2.96zm-3.595 2.116L7.583 8.68 1.03 14.73c.201 1.029 1.36 1.61 2.303 1.055zM1 13.396V2.603L6.846 8zM1.03 1.27l6.553 6.05 3.044-2.81L3.333.215C2.39-.341 1.231.24 1.03 1.27"/>
        </svg>
        <h5 class="fw-bold mt-3 mb-2" style="color: #fff;">{{ __('Baixe o nosso App') }}</h5>
        <p class="small mb-3" style="color: rgba(255, 255, 255, 0.8);">
            {{ __('Receba as vagas de emprego mais recentes diretamente no seu telemóvel.') }}
        </p>
        <a href="https://play.google.com/store/apps/details?id=net.empregosyoyota.app"
           target="_blank" rel="noopener"
           aria-label="{{ __('Baixar o app Empregos Yoyota na Google Play') }}">
            <img src="{{ asset('assets/images/GetItOnGooglePlay_Badge_Web_color_Portuguese-Portugal.svg') }}"
                 alt="{{ __('Disponível no Google Play') }}"
                 width="175" height="52"
                 loading="lazy"
                 style="height: 52px; width: auto;">
        </a>
    </div>
</div>
