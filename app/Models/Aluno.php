<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    // Especificar o nome da tabela explicitamente
    protected $table = 'alunos';

    protected $fillable = [
        'matricula',
        'nome',
        'cpf',
        'data_nascimento',
        'email',
        'curso',
        'turma',
        'turno',
        'notas',
        'presenca'
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'notas' => 'array',
        'presenca' => 'array'
    ];
}
