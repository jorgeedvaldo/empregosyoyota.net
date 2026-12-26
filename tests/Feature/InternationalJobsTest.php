<?php

namespace Tests\Feature;

use App\Models\Job;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Vagas "Internacional / Remoto" (country_id = 4): a pagina da vaga tem de
 * listar todos os paises configurados, tanto em applicantLocationRequirements
 * como em jobLocation, e as vagas de um so pais tem de continuar iguais.
 */
class InternationalJobsTest extends TestCase
{
    protected $db;
    protected $snapshotPath;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.debug' => false]);

        // Caches em ficheiro (listas, sitemap) sobrevivem entre corridas.
        Cache::flush();
        Cache::store(config('resilience.store'))->flush();

        $this->db = sys_get_temp_dir() . '/yoyota-intl-' . getmypid() . '.sqlite';
        touch($this->db);
        $this->snapshotPath = sys_get_temp_dir() . '/yoyota-intl-snap-' . getmypid() . '.json.gz';
        @unlink($this->snapshotPath);
        config([
            'resilience.snapshot.path' => $this->snapshotPath,
            'resilience.snapshot.lock_path' => $this->snapshotPath . '.lock',
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => $this->db,
        ]);
        DB::purge('sqlite');

        Schema::create('jobs', function ($t) {
            $t->increments('id');
            $t->string('title');
            $t->string('slug')->nullable();
            $t->string('company')->nullable();
            $t->string('province')->nullable();
            $t->text('description')->nullable();
            $t->string('email_or_link')->nullable();
            $t->string('photo')->nullable();
            $t->integer('country_id')->default(1);
            $t->timestamps();
        });
        Schema::create('articles', function ($t) {
            $t->increments('id');
            $t->string('title');
            $t->string('slug')->nullable();
            $t->text('description')->nullable();
            $t->string('photo')->nullable();
            $t->integer('country_id')->default(1);
            $t->timestamps();
        });
        Schema::create('categories', function ($t) {
            $t->increments('id');
            $t->string('name');
            $t->timestamps();
        });
        Schema::create('category_jobs', function ($t) {
            $t->increments('id');
            $t->integer('job_id');
            $t->integer('category_id');
        });
        Schema::create('settings', function ($t) {
            $t->increments('id');
            $t->string('key');
            $t->string('value')->nullable();
            $t->timestamps();
        });
        Schema::create('social_media_jobs', function ($t) {
            $t->increments('id');
            $t->integer('job_id');
            $t->integer('post_status')->default(0);
            $t->timestamps();
        });
    }

    protected function tearDown(): void
    {
        @unlink($this->db);
        @unlink($this->snapshotPath);
        @unlink($this->snapshotPath . '.lock');
        parent::tearDown();
    }

    protected function criarVaga(int $countryId, string $titulo): Job
    {
        // country_id nao e "fillable" no modelo: atribui-se a mao. O slug e
        // gerado pelo proprio modelo a partir do titulo.
        return Job::withoutSyncingToSearch(function () use ($countryId, $titulo) {
            $vaga = new Job([
                'title' => $titulo,
                'company' => 'Empresa',
                'province' => 'Luanda',
                'description' => '<p>Descricao</p>',
                'email_or_link' => 'rh@empresa.com',
                'photo' => 'images/jobs/default.jpg',
            ]);
            $vaga->country_id = $countryId;
            $vaga->save();

            return $vaga;
        });
    }

    /** O JobPosting do JSON-LD da pagina. */
    protected function jobPosting(string $html): array
    {
        $this->assertSame(1, preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m));
        $json = json_decode($m[1], true);
        $this->assertNotNull($json, 'O JSON-LD tem de ser JSON valido: ' . json_last_error_msg());

        foreach ($json['@graph'] as $node) {
            if (($node['@type'] ?? null) === 'JobPosting') {
                return $node;
            }
        }

        $this->fail('Nao ha JobPosting no JSON-LD.');
    }

    /** @test */
    public function a_vaga_internacional_lista_todos_os_paises_nas_duas_propriedades(): void
    {
        $vaga = $this->criarVaga(4, 'Analista Remoto');
        $paises = config('international.countries');

        $resposta = $this->get('/empregos/' . $vaga->slug);
        $resposta->assertOk();
        $posting = $this->jobPosting($resposta->getContent());

        $this->assertNotEmpty($paises);

        $applicant = array_map(function ($c) {
            $this->assertSame('Country', $c['@type']);
            return $c['name'];
        }, $posting['applicantLocationRequirements']);

        // O primeiro local e o da "province" da vaga; os restantes sao os paises.
        $primeiro = array_shift($posting['jobLocation']);
        $this->assertSame('Place', $primeiro['@type']);
        $this->assertSame('PostalAddress', $primeiro['address']['@type']);
        $this->assertSame('Luanda', $primeiro['address']['addressLocality']);

        $locations = array_map(function ($l) {
            $this->assertSame('Place', $l['@type']);
            $this->assertSame('PostalAddress', $l['address']['@type']);
            return $l['address']['addressCountry'];
        }, $posting['jobLocation']);

        $this->assertSame($paises, $applicant);
        $this->assertSame($paises, $locations);
        $this->assertContains('AO', $locations);
        $this->assertContains('US', $applicant);
        $resposta->assertSee('Internacional / Remoto');
    }

    /** @test */
    public function sem_province_a_vaga_internacional_so_tem_os_paises(): void
    {
        $vaga = Job::withoutSyncingToSearch(function () {
            $v = new Job(['title' => 'Analista Sem Local', 'company' => 'Empresa', 'province' => '', 'description' => '<p>x</p>', 'email_or_link' => 'a@b.com', 'photo' => 'images/jobs/default.jpg']);
            $v->country_id = 4;
            $v->save();
            return $v;
        });

        $posting = $this->jobPosting($this->get('/empregos/' . $vaga->slug)->getContent());

        $this->assertCount(count(config('international.countries')), $posting['jobLocation']);
        $this->assertArrayHasKey('addressCountry', $posting['jobLocation'][0]['address']);
    }

    /** @test */
    public function uma_vaga_de_angola_continua_com_um_so_local(): void
    {
        $vaga = $this->criarVaga(1, 'Analista Angolano');

        $posting = $this->jobPosting($this->get('/empregos/' . $vaga->slug)->getContent());

        $this->assertSame('AO', $posting['jobLocation']['address']['addressCountry']);
        $this->assertSame('Luanda', $posting['jobLocation']['address']['addressLocality']);
        $this->assertArrayNotHasKey('applicantLocationRequirements', $posting);
    }

    /** @test */
    public function a_pagina_de_vagas_internacionais_so_mostra_vagas_do_country_id_4(): void
    {
        $this->criarVaga(4, 'Analista Remoto');
        $this->criarVaga(1, 'Analista Angolano');

        $resposta = $this->get('/int/empregos');

        $resposta->assertOk();
        $resposta->assertSee('Analista Remoto');
        $resposta->assertDontSee('Analista Angolano');
        $resposta->assertSee('Internacional / Remoto');
    }

    /** @test */
    public function a_pagina_inicial_e_o_sitemap_apontam_para_as_vagas_internacionais(): void
    {
        $this->get('/')->assertOk()->assertSee('/int/empregos', false)->assertSee('flags/int.svg', false);
        $this->get('/sitemap-pages.xml')->assertOk()->assertSee('/int/empregos', false);
    }

    /** @test */
    public function o_globo_existe_como_ficheiro_svg(): void
    {
        $this->assertFileExists(public_path('assets/images/flags/int.svg'));
    }
}
