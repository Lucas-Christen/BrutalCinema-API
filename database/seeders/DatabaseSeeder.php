<?php

namespace Database\Seeders;

use App\Models\Filme;
use App\Models\Sala;
use App\Models\Sessao;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Mesmos dados de exemplo do BrutalCinema (Trabalhos 1 e 2).
     * Senha de todos os usuários: 123456
     */
    public function run(): void
    {
        foreach ([
            ['Administrador', 'admin@brutalcinema.com', 'admin'],
            ['Funcionário', 'func@brutalcinema.com', 'funcionario'],
            ['Diego', 'diego@brutalcinema.com', 'cliente'],
        ] as [$nome, $email, $perfil]) {
            User::create(['name' => $nome, 'email' => $email, 'password' => '123456', 'perfil' => $perfil]);
        }

        $filmes = [
            Filme::create(['titulo' => 'Conrado, Dedos de Morsa', 'sinopse' => 'Conrado com toda sua força quebra todas morsas que toca.', 'duracao_min' => 111, 'classificacao' => 'L', 'genero' => 'Terror', 'ano_lancamento' => 2026]),
            Filme::create(['titulo' => 'Murilo, em busca da fruta perfeita', 'sinopse' => 'Murilo parte em uma jornada em busca da fruta cortada em cubinhos geladinhas perfeitas.', 'duracao_min' => 96, 'classificacao' => 'L', 'genero' => 'Animação', 'ano_lancamento' => 2025]),
            Filme::create(['titulo' => 'Bruno e a Voz que o persegue', 'sinopse' => 'A história do Bruno que escuta em todos lugares a frase "OI bruno" com uma voz fina.', 'duracao_min' => 180, 'classificacao' => '18', 'genero' => 'Suspense', 'ano_lancamento' => 2023]),
        ];

        $salas = [
            Sala::create(['nome' => 'Sala 1', 'fileiras' => 8, 'assentos_por_fileira' => 12, 'tipo' => '2D']),
            Sala::create(['nome' => 'Sala 2', 'fileiras' => 6, 'assentos_por_fileira' => 10, 'tipo' => '3D']),
            Sala::create(['nome' => 'Sala IMAX', 'fileiras' => 10, 'assentos_por_fileira' => 16, 'tipo' => 'IMAX']),
        ];

        // Sessões futuras para testar a venda logo após a instalação
        foreach ([[0, 0, 1, 19], [1, 1, 1, 15], [2, 2, 2, 20]] as [$f, $s, $dias, $hora]) {
            $inicio = today()->addDays($dias)->setTime($hora, 0);
            Sessao::create([
                'filme_id' => $filmes[$f]->id,
                'sala_id' => $salas[$s]->id,
                'inicio' => $inicio,
                'fim' => Sessao::calcularFim($inicio, $filmes[$f]->duracao_min),
                'preco' => 30.00,
                'idioma' => 'dublado',
            ]);
        }
    }
}
