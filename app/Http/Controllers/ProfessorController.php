<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProfessorController extends Controller
{
    public function index()
    {
        $professores = Professor::all();
        return response()->json($professores, 200);
    }

    public function total()
    {
        $total = Professor::count();
        return response()->json([
            'total_professores' => $total,
            'message' => 'Total de professores encontrados'
        ], 200);
    }

    public function show($idProfessor)
    {
        $professor = Professor::where('matricula_funcional', $idProfessor)->first();

        if (!$professor) {
            return response()->json(['message' => 'Professor não encontrado'], 404);
        }

        return response()->json($professor, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'required|string|unique:professores,cpf',
            'data_nascimento' => 'required|date',
            'email' => 'required|email',
            'cursos' => 'required|array',
            'turnos' => 'required|array'
        ]);

        // Gerar matrícula funcional automática
        $ultimoProfessor = Professor::orderBy('id', 'desc')->first();
        $novaMatricula = $ultimoProfessor ? intval($ultimoProfessor->matricula_funcional) + 1 : 2000;

        $professor = Professor::create(array_merge($validated, [
            'matricula_funcional' => strval($novaMatricula),
            'turmas' => []
        ]));

        return response()->json($professor, 201);
    }

    public function update(Request $request, $idProfessor)
    {
        $professor = Professor::where('matricula_funcional', $idProfessor)->first();

        if (!$professor) {
            return response()->json(['message' => 'Professor não encontrado'], 404);
        }

        $validated = $request->validate([
            'nome' => 'sometimes|required|string|max:255',
            'cpf' => 'sometimes|required|string|unique:professores,cpf,' . $professor->id,
            'data_nascimento' => 'sometimes|required|date',
            'email' => 'sometimes|required|email',
            'cursos' => 'sometimes|required|array',
            'turmas' => 'sometimes|array',
            'turnos' => 'sometimes|required|array'
        ]);

        $professor->update($validated);

        return response()->json($professor, 200);
    }

    public function partialUpdate(Request $request, $idProfessor)
    {
        $professor = Professor::where('matricula_funcional', $idProfessor)->first();

        if (!$professor) {
            return response()->json(['message' => 'Professor não encontrado'], 404);
        }

        $validated = $request->validate([
            'nome' => 'sometimes|string|max:255',
            'cpf' => 'sometimes|string|unique:professores,cpf,' . $professor->id,
            'data_nascimento' => 'sometimes|date',
            'email' => 'sometimes|email',
            'cursos' => 'sometimes|array',
            'turmas' => 'sometimes|array',
            'turnos' => 'sometimes|array'
        ]);

        $professor->update($validated);

        return response()->json($professor, 200);
    }

    public function destroy($idProfessor)
    {
        $professor = Professor::where('matricula_funcional', $idProfessor)->first();

        if (!$professor) {
            return response()->json(['message' => 'Professor não encontrado'], 404);
        }

        $professor->delete();

        return response()->json(null, 204);
    }
}
