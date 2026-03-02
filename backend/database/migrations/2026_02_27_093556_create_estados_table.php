<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('cad_estado', function (Blueprint $table) {
        $table->id();
        $table->string('descricao', 80);
        $table->char('sigla', 2)->unique();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('cad_estado');
}
};
