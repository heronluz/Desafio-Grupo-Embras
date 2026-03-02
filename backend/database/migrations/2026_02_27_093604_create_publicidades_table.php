<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cad_publicidade', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 150);
            $table->text('descricao');
            $table->string('imagem', 255);
            $table->string('botao_link', 500);
            $table->string('titulo_botao_link', 80);
            $table->date('dt_inicio');
            $table->date('dt_fim');
            $table->timestamp('encerrada_em')->nullable();
            $table->timestamps();
        });

        // CHECK constraint (PostgreSQL) - forma compatível
        DB::statement("ALTER TABLE cad_publicidade ADD CONSTRAINT ck_publicidade_dt CHECK (dt_fim >= dt_inicio)");
    }

    public function down(): void
    {
        // remover constraint antes de dropar (boa prática)
        DB::statement("ALTER TABLE cad_publicidade DROP CONSTRAINT IF EXISTS ck_publicidade_dt");
        Schema::dropIfExists('cad_publicidade');
    }
};
