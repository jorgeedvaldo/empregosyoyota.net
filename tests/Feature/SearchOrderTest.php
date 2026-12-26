<?php

namespace Tests\Feature;

use App\Models\Job;
use Carbon\Carbon;
use Tests\Concerns\CreatesPublicSiteDatabase;
use Tests\TestCase;

/**
 * A pesquisa mostra sempre as vagas mais recentes primeiro, qualquer que seja
 * o motor (base de dados, por omissao, ou indice TNTSearch). A relevancia nao
 * altera a ordem.
 */
class SearchOrderTest extends TestCase
{
    use CreatesPublicSiteDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bootSiteDatabase();

        // Motor de pesquisa em memoria (o indice TNTSearch nao existe nos testes).
        config(['scout.driver' => 'collection']);
    }

    protected function tearDown(): void
    {
        $this->dropSiteDatabase();
        parent::tearDown();
    }

    public static function motores(): array
    {
        return ['base de dados' => ['database'], 'tntsearch' => ['tntsearch']];
    }

    protected function vaga(string $titulo, string $quando, string $provincia = 'Luanda', string $descricao = ''): Job
    {
        $vaga = $this->criarVaga(1, $titulo);
        $vaga->forceFill(['created_at' => Carbon::parse($quando), 'province' => $provincia, 'description' => $descricao])->saveQuietly();

        return $vaga;
    }

    /** Titulos pela ordem em que aparecem na pagina. */
    protected function ordem(string $url, array $titulos): array
    {
        $html = $this->get($url)->assertOk()->getContent();
        $posicoes = [];
        foreach ($titulos as $t) {
            $pos = strpos($html, 'class="job-card-item"') === false ? false : strpos($html, '>' . $t . '<');
            if ($pos !== false) {
                $posicoes[$t] = $pos;
            }
        }
        asort($posicoes);

        return array_keys($posicoes);
    }

    /**
     * @test
     * @dataProvider motores
     */
    public function os_resultados_vem_do_mais_recente_para_o_mais_antigo_e_nao_por_relevancia(string $motor): void
    {
        config(['search.driver' => $motor]);

        // O titulo mais antigo e o mais "relevante" (termo no titulo); o mais
        // recente so o tem na descricao. Mesmo assim o recente vem primeiro.
        $this->vaga('Analista Antigo', '2026-01-10 10:00:00');
        $this->vaga('Gestor Intermedio', '2026-06-10 10:00:00', 'Luanda', 'procuramos analista');
        $this->vaga('Gestor Recente', '2026-12-01 10:00:00', 'Luanda', 'perfil de analista');
        $this->vaga('Contabilista', '2026-12-20 10:00:00', 'Luanda', 'sem o termo');

        $ordem = $this->ordem('/pesquisar?query=analista', ['Analista Antigo', 'Gestor Intermedio', 'Gestor Recente', 'Contabilista']);

        $this->assertSame(['Gestor Recente', 'Gestor Intermedio', 'Analista Antigo'], $ordem);
    }

    /**
     * @test
     * @dataProvider motores
     */
    public function a_localizacao_filtra_e_a_ordem_continua_a_ser_a_data(string $motor): void
    {
        config(['search.driver' => $motor]);

        $this->vaga('Analista A', '2026-03-01 10:00:00', 'Luanda');
        $this->vaga('Analista B', '2026-05-01 10:00:00', 'Benguela');
        $this->vaga('Analista C', '2026-09-01 10:00:00', 'Luanda');

        $ordem = $this->ordem('/pesquisar?query=analista&location=Luanda', ['Analista A', 'Analista B', 'Analista C']);
        $this->assertSame(['Analista C', 'Analista A'], $ordem);

        // So localizacao, sem termo.
        $ordem = $this->ordem('/pesquisar?location=Luanda', ['Analista A', 'Analista B', 'Analista C']);
        $this->assertSame(['Analista C', 'Analista A'], $ordem);
    }

    /**
     * @test
     * @dataProvider motores
     */
    public function sem_termo_nem_localizacao_lista_tudo_do_mais_recente_para_o_mais_antigo(string $motor): void
    {
        config(['search.driver' => $motor]);

        $this->vaga('Vaga 1', '2026-02-01 10:00:00');
        $this->vaga('Vaga 2', '2026-08-01 10:00:00');
        $this->vaga('Vaga 3', '2026-04-01 10:00:00');

        $this->assertSame(['Vaga 2', 'Vaga 3', 'Vaga 1'], $this->ordem('/pesquisar', ['Vaga 1', 'Vaga 2', 'Vaga 3']));
    }

    /**
     * @test
     * @dataProvider motores
     */
    public function pesquisa_sem_resultados_mostra_a_mensagem_e_pagina_o_resto(string $motor): void
    {
        config(['search.driver' => $motor]);

        $this->vaga('Analista', '2026-02-01 10:00:00');
        $this->get('/pesquisar?query=zzzinexistente')->assertOk()->assertSee('Nenhuma vaga encontrada');

        // Mais de uma pagina: a ligacao para a 2.a pagina mantem a pesquisa.
        for ($i = 1; $i <= 31; $i++) {
            $this->vaga('Contador ' . $i, '2026-03-' . str_pad((string) (($i % 28) + 1), 2, '0', STR_PAD_LEFT) . ' 10:00:00');
        }
        $html = $this->get('/pesquisar?query=contador')->assertOk()->getContent();
        $this->assertStringContainsString('query=contador', $html);
        $this->assertStringContainsString('page=2', $html);
    }

    /** @test */
    public function a_vaga_nova_aparece_mesmo_que_o_indice_de_texto_nao_a_conheca(): void
    {
        // Reproduz o problema real: o indice (TNTSearch) esta desatualizado e
        // so conhece vagas antigas. Aqui o motor de texto nem devolve nada.
        config(['scout.driver' => 'null']);

        $this->vaga('Vaga para Técnico de Instrumentos Offshore', '2023-12-19 10:00:00', 'Luanda', 'sistemas de bordo');
        $this->vaga('Recruta-se Técnico de Sistemas e Infraestrutura de TI', '2026-12-22 10:00:00', 'Luanda', 'Empresa em Angola');

        $ordem = $this->ordem('/pesquisar?query=' . urlencode('Técnico de Sistemas'), [
            'Vaga para Técnico de Instrumentos Offshore',
            'Recruta-se Técnico de Sistemas e Infraestrutura de TI',
        ]);

        // A nova vem primeiro; a antiga tambem tem as duas palavras (titulo + descricao).
        $this->assertSame(['Recruta-se Técnico de Sistemas e Infraestrutura de TI', 'Vaga para Técnico de Instrumentos Offshore'], $ordem);
    }

    /** @test */
    public function todas_as_palavras_tem_de_aparecer_e_as_de_ligacao_sao_ignoradas(): void
    {
        $this->vaga('Técnico de Sistemas', '2026-05-01 10:00:00');
        $this->vaga('Técnico Sistemas Júnior', '2026-04-01 10:00:00');   // sem "de"
        $this->vaga('Técnico de Eletricidade', '2026-06-01 10:00:00');   // falta "sistemas"
        $this->vaga('Gestor de Sistemas', '2026-07-01 10:00:00');        // falta "tecnico"

        $ordem = $this->ordem('/pesquisar?query=' . urlencode('Técnico de Sistemas'), [
            'Técnico de Sistemas', 'Técnico Sistemas Júnior', 'Técnico de Eletricidade', 'Gestor de Sistemas',
        ]);

        $this->assertSame(['Técnico de Sistemas', 'Técnico Sistemas Júnior'], $ordem);
    }

    /** @test */
    public function termos_so_com_palavras_de_ligacao_ou_simbolos_nao_dao_erro(): void
    {
        $this->vaga('Programador C# Sénior', '2026-05-01 10:00:00');

        $this->get('/pesquisar?query=' . urlencode('de'))->assertOk();
        $this->get('/pesquisar?query=' . urlencode('%_\\'))->assertOk();
        $this->assertSame(['Programador C# Sénior'], $this->ordem('/pesquisar?query=' . urlencode('C#'), ['Programador C# Sénior']));
    }
}
