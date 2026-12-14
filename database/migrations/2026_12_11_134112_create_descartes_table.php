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
        Schema::create('descartes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ponto_coleta_id')
                ->constrained('ponto_coletas')
                ->cascadeOnDelete();
            $table->string('cidadao_nome');
            $table->decimal('peso_kg', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('descartes');
    }
};