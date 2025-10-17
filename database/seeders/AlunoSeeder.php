<?php

namespace Database\Seeders;

use App\Models\Aluno;
use Illuminate\Database\Seeder;

class AlunoSeeder extends Seeder
{
    public function run()
    {
        Aluno::create([
            'matricula' => '1001',
            'nome' => 'João Silva',
            'cpf' => '12345678901',
            'data_nascimento' => '2000-05-15',
            'email' => 'joao.silva@escola.com',
            'curso' => 'Análise e Desenvolvimento de Sistemas',
            'turma' => 'ADS-N3',
            'turno' => 'Noite',
            'notas' => [
                ['disciplina' => 'Programação Web', 'nota' => 8.5],
                ['disciplina' => 'Banco de Dados', 'nota' => 9.0]
            ],
            'presenca' => [
                'total_aulas' => 60,
                'presencas' => 55,
                'faltas' => 5
            ]
        ]);

        Aluno::create([
            'matricula' => '1002',
            'nome' => 'Maria Santos',
            'cpf' => '98765432109',
            'data_nascimento' => '1999-08-22',
            'email' => 'maria.santos@escola.com',
            'curso' => 'Administração',
            'turma' => 'ADM-N2',
            'turno' => 'Manhã',
            'notas' => [
                ['disciplina' => 'Gestão Empresarial', 'nota' => 9.5],
                ['disciplina' => 'Contabilidade', 'nota' => 8.0]
            ],
            'presenca' => [
                'total_aulas' => 50,
                'presencas' => 48,
                'faltas' => 2
            ]
        ]);
    }
}
