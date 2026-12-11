<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PontoColeta;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        PontoColeta::create([
            'nome' => 'Ecoponto Central',
            'bairro' => 'Centro',
            'tipo_residuo' => 'Eletrônicos',
            'ativo' => true,
        ]);

        PontoColeta::create([
            'nome' => 'Cooperativa Verde Vida',
            'bairro' => 'São Roque',
            'tipo_residuo' => 'Plástico e Papel',
            'ativo' => true,
        ]);

        PontoColeta::create([
            'nome' => 'Posto Comunitário Norte',
            'bairro' => 'Industrial',
            'tipo_residuo' => 'Óleo de Cozinha',
            'ativo' => false,
        ]);
    }
}
