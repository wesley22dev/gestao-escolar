<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    use HasFactory;

    // Especificar o nome da tabela explicitamente
    protected $table = 'professores';

    protected $fillable = [
        'matricula_funcional',
        'nome',
        'cpf',
        'data_nascimento',
        'email',
        'cursos',
        'turmas',
        'turnos'
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'cursos' => 'array',
        'turmas' => 'array',
        'turnos' => 'array'
    ];
}
