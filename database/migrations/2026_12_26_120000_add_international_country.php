<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Cria o "pais" Internacional / Remoto com o id 4, que e o que as vagas
 * internacionais usam em country_id. So serve para o painel de
 * administracao (o seletor de pais dos rascunhos le desta tabela): as
 * paginas publicas nao dependem desta linha.
 *
 * Nao faz nada se o id 4 ja existir ou se o nome ja estiver em uso.
 */
return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('countries')) {
            return;
        }

        $name = config('international.name', 'Internacional / Remoto');

        if (DB::table('countries')->where('id', 4)->exists()
            || DB::table('countries')->where('name', $name)->exists()) {
            return;
        }

        DB::table('countries')->insert([
            'id' => 4,
            'name' => $name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        // Nao se apaga: pode ja haver vagas com country_id = 4.
    }
};
