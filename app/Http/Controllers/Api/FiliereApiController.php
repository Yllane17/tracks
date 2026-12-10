<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FiliereApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filieres = Filiere::query()
            ->with('departement')
            ->when($request->filled('departement'), function ($query) use ($request) {
                $query->where('id_departement', (int) $request->query('departement'));
            })
            ->orderBy('nom_filiere')
            ->get();

        return response()->json(['data' => $filieres]);
    }

    public function show(Filiere $filiere): JsonResponse
    {
        $filiere->load(['departement', 'niveaux']);

        return response()->json(['data' => $filiere]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code_filiere' => ['required', 'string', 'max:10', Rule::unique('filiere', 'code_filiere')],
            'nom_filiere' => ['required', 'string', 'max:120'],
            'description_filiere' => ['nullable', 'string', 'max:255'],
            'duree_filiere' => ['nullable', 'string', 'max:120'],
            'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
        ]);

        $filiere = Filiere::create($data);
        $filiere->load(['departement', 'niveaux']);

        return response()->json([
            'message' => 'Filière créée avec succès.',
            'data' => $filiere,
        ], Response::HTTP_CREATED);
    }

    public function update(Request $request, Filiere $filiere): JsonResponse
    {
        $partiel = $request->isMethod('patch');
        $requis = $partiel ? 'sometimes' : 'required';

        if ($request->exists('code_filiere') && $request->input('code_filiere') !== $filiere->code_filiere) {
            throw ValidationException::withMessages([
                'code_filiere' => ['Le code de la filière ne peut pas être modifié.'],
            ]);
        }

        $data = $request->validate([
            'code_filiere' => ['sometimes', 'string', 'max:10', Rule::in([$filiere->code_filiere])],
            'nom_filiere' => [$requis, 'string', 'max:120'],
            'description_filiere' => ['nullable', 'string', 'max:255'],
            'duree_filiere' => ['nullable', 'string', 'max:120'],
            'id_departement' => [$requis, 'integer', 'exists:departement,id_departement'],
        ]);

        unset($data['code_filiere']);
        $filiere->update($data);
        $filiere->load(['departement', 'niveaux']);

        return response()->json([
            'message' => 'Filière modifiée avec succès.',
            'data' => $filiere,
        ]);
    }

    public function destroy(Filiere $filiere): JsonResponse|Response
    {
        if ($filiere->ues()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer cette filière : des unités d’enseignement y sont rattachées.',
            ], Response::HTTP_CONFLICT);
        }

        if ($filiere->evenements()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer cette filière : des événements y sont rattachés.',
            ], Response::HTTP_CONFLICT);
        }

        $filiere->delete();

        return response()->noContent();
    }
}
