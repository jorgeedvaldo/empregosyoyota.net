<?php

namespace Tests\Feature;

use Tests\Concerns\CreatesPublicSiteDatabase;
use Tests\TestCase;

/**
 * Multi-idioma: portugues sem prefixo (padrao), ingles em /en/...
 */
class LocaleTest extends TestCase
{
    use CreatesPublicSiteDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bootSiteDatabase();
    }

    protected function tearDown(): void
    {
        $this->dropSiteDatabase();
        parent::tearDown();
    }

    /** @test */
    public function as_paginas_traduzidas_respondem_em_portugues_e_em_ingles(): void
    {
        foreach (['/', '/about', '/empregos', '/articles', '/modelos-de-curriculos', '/ao/empregos', '/int/empregos', '/pesquisar?query=a'] as $path) {
            $this->get($path)->assertOk();

            $en = '/en' . ($path === '/' ? '' : $path);
            $this->get($en)->assertOk();
        }
    }

    /** @test */
    public function o_ingles_vem_do_prefixo_e_o_html_declara_a_lingua(): void
    {
        $pt = $this->get('/')->getContent();
        $en = $this->get('/en')->getContent();

        $this->assertStringContainsString('<html lang="pt-PT">', $pt);
        $this->assertStringContainsString('content="pt_PT"', $pt);
        $this->assertStringContainsString('<html lang="en">', $en);
        $this->assertStringContainsString('content="en_US"', $en);

        // Nao ha "memoria" entre pedidos: depois de /en, / volta a ser portugues.
        $this->assertStringContainsString('<html lang="pt-PT">', $this->get('/')->getContent());
    }

    /** @test */
    public function a_pagina_inicial_em_ingles_esta_traduzida_e_a_portuguesa_nao_mudou(): void
    {
        $pt = $this->get('/')->getContent();
        // Comentarios HTML nao contam: so o texto que o visitante ve.
        $en = preg_replace('/<!--.*?-->/s', '', $this->get('/en')->getContent());

        $this->assertStringContainsString('Pesquisar Vagas', $pt);
        $this->assertStringNotContainsString('Search Jobs', $pt);

        $this->assertStringContainsString('Search Jobs', $en);
        $this->assertStringContainsString('Jobs by Country', $en);
        $this->assertStringNotContainsString('Pesquisar Vagas', $en);
        $this->assertStringNotContainsString('Vagas por País', $en);
        $this->assertStringNotContainsString('Todos os direitos reservados', $en);
    }

    /** @test */
    public function os_links_internos_em_ingles_ficam_em_ingles(): void
    {
        $en = $this->get('/en')->getContent();

        $this->assertStringContainsString('href="' . url('/en/empregos') . '"', $en);
        $this->assertStringContainsString('href="' . url('/en/about') . '"', $en);
        $this->assertStringContainsString('href="' . url('/en/int/empregos') . '"', $en);
        // O formulario de pesquisa tambem.
        $this->assertStringContainsString('action="' . url('/en/pesquisar') . '"', $en);

        // Em portugues nada leva ao /en, a nao ser o seletor de idioma e o hreflang.
        $pt = preg_replace('#<link rel="alternate" hreflang[^>]*>#', '', $this->get('/')->getContent());
        $pt = preg_replace('#<li class="nav-item d-flex align-items-center language-switcher".*?</li>#s', '', $pt);
        $this->assertStringNotContainsString(url('/en/'), str_replace('/en/onlineocr', '', $pt));
    }

    /** @test */
    public function o_seletor_de_idioma_e_o_hreflang_apontam_para_a_outra_versao(): void
    {
        $this->criarVaga(1, 'Analista de Dados');

        // Listagens com canonical para outra pagina nao anunciam hreflang.
        $this->assertStringNotContainsString('hreflang="en" href', $this->get('/ao/empregos')->getContent());
        $this->assertStringNotContainsString('hreflang="en" href', $this->get('/pesquisar?query=a')->getContent());

        $pt = $this->get('/empregos')->getContent();
        $this->assertStringContainsString('<link rel="alternate" hreflang="en" href="' . url('/en/empregos') . '" />', $pt);
        $this->assertStringContainsString('<link rel="alternate" hreflang="pt-PT" href="' . url('/empregos') . '" />', $pt);
        $this->assertStringContainsString('<link rel="alternate" hreflang="x-default" href="' . url('/empregos') . '" />', $pt);
        $this->assertStringContainsString('class="nav-link px-2 "', $pt);
        $this->assertStringContainsString('href="' . url('/en/empregos') . '" hreflang="en"', $pt);

        $en = $this->get('/en/empregos')->getContent();
        $this->assertStringContainsString('<link rel="alternate" hreflang="pt-PT" href="' . url('/empregos') . '" />', $en);
        $this->assertStringContainsString('<link rel="alternate" hreflang="en" href="' . url('/en/empregos') . '" />', $en);
        $this->assertStringContainsString('href="' . url('/empregos') . '" hreflang="pt"', $en);
        $this->assertStringContainsString('<link rel="canonical" href="' . url('/en/empregos') . '"/>', $en);
    }

    /** @test */
    public function o_seletor_preserva_a_pesquisa(): void
    {
        $en = $this->get('/pesquisar?query=analista&location=Luanda')->getContent();

        $this->assertStringContainsString('href="' . url('/en/pesquisar') . '?location=Luanda&amp;query=analista" hreflang="en"', $en);
    }

    /** @test */
    public function a_pagina_da_vaga_em_ingles_tem_a_interface_traduzida_mas_canonical_portugues(): void
    {
        $vaga = $this->criarVaga(1, 'Analista de Dados');

        $pt = $this->get('/empregos/' . $vaga->slug)->getContent();
        $en = $this->get('/en/empregos/' . $vaga->slug)->assertOk()->getContent();

        $this->assertStringContainsString('Voltar às vagas', $pt);
        $this->assertStringContainsString('Back to jobs', $en);
        $this->assertStringNotContainsString('Voltar às vagas', $en);
        $this->assertStringNotContainsString('Descrição da Vaga', $en);

        // O conteudo e portugues: a versao /en nao compete com a original.
        $canonical = url('/empregos/' . $vaga->slug);
        $this->assertStringContainsString('<link rel="canonical" href="' . $canonical . '"/>', $en);
        $this->assertStringNotContainsString('hreflang="en" href', $en);
        $this->assertStringNotContainsString('hreflang="en" href', $pt);

        // A vaga em si ("Analista de Dados") nao e traduzida.
        $this->assertStringContainsString('Analista de Dados', $en);
    }

    /** @test */
    public function paginas_so_em_portugues_nao_tem_versao_inglesa_e_o_seletor_leva_ao_inicio_ingles(): void
    {
        $docs = $this->get('/biblioteca-de-documentos-legais')->assertOk()->getContent();

        $this->assertStringNotContainsString('hreflang="en" href', $docs);
        $this->assertStringContainsString('href="' . url('/en') . '" hreflang="en"', $docs);

        $this->get('/en/biblioteca-de-documentos-legais')->assertNotFound();
        $this->get('/en/vagas-de-emprego-em-angola')->assertNotFound();
    }

    /** @test */
    public function o_menu_ferramentas_foi_removido_e_o_dashboard_deixou_de_existir(): void
    {
        $this->get('/dashboard')->assertNotFound();
        $this->get('/en/dashboard')->assertNotFound();

        foreach (['/', '/en'] as $path) {
            $html = $this->get($path)->getContent();
            $this->assertStringNotContainsString('/dashboard', $html);
            $this->assertStringNotContainsString('bi-tools', $html);
        }

        $xml = $this->get('/sitemap-pages.xml')->getContent();
        $this->assertStringNotContainsString('dashboard', $xml);
    }

    /** @test */
    public function termos_e_documentacao_da_api_tem_versao_inglesa(): void
    {
        $pt = $this->get('/terms')->assertOk()->getContent();
        $en = $this->get('/en/terms')->assertOk()->getContent();
        $this->assertStringContainsString('Termos e Condições de Uso', $pt);
        $this->assertStringNotContainsString('courtesy translation', $pt);
        $this->assertStringContainsString('Terms and Conditions of Use', $en);
        $this->assertStringContainsString('courtesy translation', $en);
        $this->assertStringNotContainsString('Termos e Condições de Uso', $en);
        $this->assertStringContainsString('hreflang="en" href="' . url('/en/terms') . '"', $pt);

        $pt = $this->get('/api-docs')->assertOk()->getContent();
        $en = $this->get('/en/api-docs')->assertOk()->getContent();
        $this->assertStringContainsString('Listar vagas', $pt);
        $this->assertStringContainsString('1. List jobs', $en);
        $this->assertStringNotContainsString('Listar vagas', $en);
        // Exemplos de codigo ficam iguais.
        $this->assertStringContainsString("fetch('https://empregosyoyota.net/api/jobs'", $en);
    }

    /** @test */
    public function o_404_respeita_a_lingua_do_url(): void
    {
        $pt = $this->get('/nao-existe')->assertNotFound()->getContent();
        $en = $this->get('/en/nao-existe')->assertNotFound()->getContent();

        $this->assertStringContainsString('Página Não Encontrada', $pt);
        $this->assertStringContainsString('Page Not Found', $en);
        $this->assertStringContainsString('<html lang="en">', $en);
    }

    /** @test */
    public function o_rodape_em_ingles_nao_leva_as_landings_em_portugues(): void
    {
        $pt = $this->get('/')->getContent();
        $en = $this->get('/en')->getContent();

        $this->assertStringContainsString(url('/vagas-de-emprego-em-angola'), $pt);
        $this->assertStringNotContainsString('/vagas-de-emprego-', $en);
    }

    /** @test */
    public function o_sitemap_inclui_as_paginas_inglesas(): void
    {
        $xml = $this->get('/sitemap-pages.xml')->assertOk()->getContent();

        foreach (['/en', '/en/empregos', '/en/articles', '/en/about', '/en/int/empregos', '/en/terms', '/en/api-docs'] as $path) {
            $this->assertStringContainsString('<loc>' . url($path) . '</loc>', $xml);
        }
        $this->assertStringNotContainsString('/en/vagas-de-emprego', $xml);
    }

    /** @test */
    public function o_ficheiro_de_traducao_cobre_todas_as_chaves_usadas(): void
    {
        $en = json_decode(file_get_contents(base_path('lang/en.json')), true);
        $this->assertIsArray($en);

        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views')));
        $missing = [];
        foreach ($files as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }
            preg_match_all("/__\\(\\s*'((?:[^'\\\\]|\\\\.)*)'/", file_get_contents($file->getPathname()), $m);
            foreach ($m[1] as $key) {
                $key = str_replace("\\'", "'", $key);
                if (! array_key_exists($key, $en)) {
                    $missing[] = $key;
                }
            }
        }

        $this->assertSame([], array_values(array_unique($missing)), 'Chaves em falta em lang/en.json');
    }
}
