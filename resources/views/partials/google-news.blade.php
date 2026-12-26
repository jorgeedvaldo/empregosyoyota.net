{{--
    Convite a seguir a Empregos Yoyota no Google Notícias.
    Card reutilizável, colocado logo no início do conteúdo (vagas e artigos).
--}}
<div class="card google-news-card my-4 border shadow-sm" style="border-radius: 16px; overflow: hidden;">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="google-news-icon flex-shrink-0 d-flex align-items-center justify-content-center"
                 style="width: 56px; height: 56px; border-radius: 14px; background: #eaf1fe;">
                <i class="bi bi-journal-text" style="font-size: 1.6rem; color: #4285F4;" aria-hidden="true"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1" style="color: #0f172a; line-height: 1.3;">
                    {{ __('Siga a Empregos Yoyota no') }}
                    <span style="color:#4285F4;">G</span><span style="color:#EA4335;">o</span><span style="color:#FBBC05;">o</span><span style="color:#4285F4;">g</span><span style="color:#34A853;">l</span><span style="color:#EA4335;">e</span>
                    {{ __('Notícias') }}
                </h5>
                <p class="mb-0 small" style="color: #64748b;">
                    {{ __('Receba as vagas e as notícias mais recentes diretamente no seu feed.') }}
                </p>
            </div>
        </div>
        <a href="https://www.google.com/preferences/source?q=empregosyoyota.net"
           target="_blank" rel="noopener"
           class="btn w-100 fw-bold d-flex align-items-center justify-content-center gap-2"
           style="background: #4285F4; color: #ffffff; border-radius: 50px; padding: 0.75rem 1.5rem;"
           aria-label="{{ __('Seguir a Empregos Yoyota no Google Notícias') }}">
            {{ __('Seguir') }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</div>

<style>
    .google-news-card .btn:hover {
        background: #3367d6 !important;
        color: #ffffff;
    }
</style>
