<?php

namespace Tests\Feature;

use App\Models\Job;
use Carbon\Carbon;
use Tests\Concerns\CreatesPublicSiteDatabase;
use Tests\TestCase;

/**
 * A pesquisa mostra sempre as vagas mais recentes primeiro. O indice de
 * texto so decide quais correspondem; a relevancia nao altera a ordem.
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

    /** @test */
    public function os_resultados_vem_do_mais_recente_para_o_mais_antigo_e_nao_por_relevancia(): void
    {
        // O titulo mais antigo e o mais "relevante" (termo no titulo); o mais
        // recente so o tem na descricao. Mesmo assim o recente vem primeiro.
        $this->vaga('Analista Antigo', '2026-01-10 10:00:00');
        $this->vaga('Gestor Intermedio', '2026-06-10 10:00:00', 'Luanda', 'procuramos analista');
        $this->vaga('Gestor Recente', '2026-12-01 10:00:00', 'Luanda', 'perfil de analista');
        $this->vaga('Contabilista', '2026-12-20 10:00:00', 'Luanda', 'sem o termo');

        $ordem = $this->ordem('/pesquisar?query=analista', ['Analista Antigo', 'Gestor Intermedio', 'Gestor Recente', 'Contabilista']);

        $this->assertSame(['Gestor Recente', 'Gestor Intermedio', 'Analista Antigo'], $ordem);
    }

    /** @test */
    public function a_localizacao_filtra_e_a_ordem_continua_a_ser_a_data(): void
    {
        $this->vaga('Analista A', '2026-03-01 10:00:00', 'Luanda');
        $this->vaga('Analista B', '2026-05-01 10:00:00', 'Benguela');
        $this->vaga('Analista C', '2026-09-01 10:00:00', 'Luanda');

        $ordem = $this->ordem('/pesquisar?query=analista&location=Luanda', ['Analista A', 'Analista B', 'Analista C']);
        $this->assertSame(['Analista C', 'Analista A'], $ordem);

        // So localizacao, sem termo.
        $ordem = $this->ordem('/pesquisar?location=Luanda', ['Analista A', 'Analista B', 'Analista C']);
        $this->assertSame(['Analista C', 'Analista A'], $ordem);
    }

    /** @test */
    public function sem_termo_nem_localizacao_lista_tudo_do_mais_recente_para_o_mais_antigo(): void
    {
        $this->vaga('Vaga 1', '2026-02-01 10:00:00');
        $this->vaga('Vaga 2', '2026-08-01 10:00:00');
        $this->vaga('Vaga 3', '2026-04-01 10:00:00');

        $this->assertSame(['Vaga 2', 'Vaga 3', 'Vaga 1'], $this->ordem('/pesquisar', ['Vaga 1', 'Vaga 2', 'Vaga 3']));
    }

    /** @test */
    public function pesquisa_sem_resultados_mostra_a_mensagem_e_pagina_o_resto(): void
    {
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
}
