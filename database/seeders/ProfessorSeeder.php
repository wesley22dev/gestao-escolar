<?php

namespace Database\Seeders;

use App\Models\Professor;
use Illuminate\Database\Seeder;

class ProfessorSeeder extends Seeder
{
    public function run()
    {
        // Usar o model Professor corrigido
        Professor::create([
            'matricula_funcional' => '2001',
            'nome' => 'Carlos Oliveira',
            'cpf' => '11122233344',
            'data_nascimento' => '1980-03-10',
            'email' => 'carlos.oliveira@escola.com',
            'cursos' => ['Análise e Desenvolvimento de Sistemas', 'Engenharia de Software'],
            'turmas' => ['ADS-N3', 'ES-N1'],
            'turnos' => ['Noite']
        ]);

        Professor::create([
            'matricula_funcional' => '2002',
            'nome' => 'Ana Costa',
            'cpf' => '55566677788',
            'data_nascimento' => '1975-12-05',
            'email' => 'ana.costa@escola.com',
            'cursos' => ['Administração', 'Gestão Empresarial'],
            'turmas' => ['ADM-N2', 'GE-N1'],
            'turnos' => ['Manhã', 'Tarde']
        ]);
    }
}
