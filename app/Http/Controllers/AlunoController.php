<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AlunoController extends Controller
{
    public function index()
    {
        $alunos = Aluno::all();
        return response()->json($alunos, 200);
    }

    public function total()
    {
        $total = Aluno::count();
        return response()->json([
            'total_alunos' => $total,
            'message' => 'Total de alunos encontrados'
        ], 200);
    }

    public function show($matricula)
    {
        $aluno = Aluno::where('matricula', $matricula)->first();

        if (!$aluno) {
            return response()->json(['message' => 'Aluno não encontrado'], 404);
        }

        return response()->json($aluno, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'required|string|unique:alunos,cpf',
            'data_nascimento' => 'required|date',
            'email' => 'required|email',
            'curso' => 'required|string',
            'turno' => 'required|string|in:Manhã,Tarde,Noite'
        ]);

        // Gerar matrícula automática
        $ultimoAluno = Aluno::orderBy('id', 'desc')->first();
        $novaMatricula = $ultimoAluno ? intval($ultimoAluno->matricula) + 1 : 1000;

        $aluno = Aluno::create(array_merge($validated, [
            'matricula' => strval($novaMatricula),
            'notas' => [],
            'presenca' => []
        ]));

        return response()->json($aluno, 201);
    }

    public function update(Request $request, $matricula)
    {
        $aluno = Aluno::where('matricula', $matricula)->first();

        if (!$aluno) {
            return response()->json(['message' => 'Aluno não encontrado'], 404);
        }

        $validated = $request->validate([
            'nome' => 'sometimes|required|string|max:255',
            'cpf' => 'sometimes|required|string|unique:alunos,cpf,' . $aluno->id,
            'data_nascimento' => 'sometimes|required|date',
            'email' => 'sometimes|required|email',
            'curso' => 'sometimes|required|string',
            'turma' => 'sometimes|string',
            'turno' => 'sometimes|required|string|in:Manhã,Tarde,Noite',
            'notas' => 'sometimes|array',
            'presenca' => 'sometimes|array'
        ]);

        $aluno->update($validated);

        return response()->json($aluno, 200);
    }

    public function partialUpdate(Request $request, $matricula)
    {
        $aluno = Aluno::where('matricula', $matricula)->first();

        if (!$aluno) {
            return response()->json(['message' => 'Aluno não encontrado'], 404);
        }

        $validated = $request->validate([
            'nome' => 'sometimes|string|max:255',
            'cpf' => 'sometimes|string|unique:alunos,cpf,' . $aluno->id,
            'data_nascimento' => 'sometimes|date',
            'email' => 'sometimes|email',
            'curso' => 'sometimes|string',
            'turma' => 'sometimes|string',
            'turno' => 'sometimes|string|in:Manhã,Tarde,Noite',
            'notas' => 'sometimes|array',
            'presenca' => 'sometimes|array'
        ]);

        $aluno->update($validated);

        return response()->json($aluno, 200);
    }

    public function destroy($matricula)
    {
        $aluno = Aluno::where('matricula', $matricula)->first();

        if (!$aluno) {
            return response()->json(['message' => 'Aluno não encontrado'], 404);
        }

        $aluno->delete();

        return response()->json(null, 204);
    }
}
