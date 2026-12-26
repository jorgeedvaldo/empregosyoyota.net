<?php

namespace Tests\Concerns;

use App\Models\Job;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Base de dados SQLite temporaria com as tabelas que as paginas publicas
 * leem, mais um helper para criar vagas.
 */
trait CreatesPublicSiteDatabase
{
    protected $db;
    protected $snapshotPath;

    protected function bootSiteDatabase(): void
    {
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
        Schema::create('curriculos', function ($t) {
            $t->increments('id');
            $t->string('title');
            $t->string('slug')->nullable();
            $t->string('author');
            $t->longText('description');
            $t->string('link')->nullable();
            $t->string('photo');
            $t->timestamps();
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

    protected function dropSiteDatabase(): void
    {
        @unlink($this->db);
        @unlink($this->snapshotPath);
        @unlink($this->snapshotPath . '.lock');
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
}
