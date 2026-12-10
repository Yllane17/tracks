<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Niveau;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NiveauApiController extends Controller
{
    public function index(): JsonResponse
    {
        $niveaux = Niveau::with('filieres')
            ->orderBy('libelle_niveau')
            ->get();

        return response()->json(['data' => $niveaux]);
    }

    public function show(Niveau $niveau): JsonResponse
    {
        $niveau->load('filieres')->loadCount('classes');

        return response()->json(['data' => $niveau]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'libelle_niveau' => ['required', 'string', 'max:120'],
            'filieres' => ['required', 'array'],
            'filieres.*' => ['string', 'exists:filiere,code_filiere'],
        ]);

        $niveau = Niveau::create(['libelle_niveau' => $data['libelle_niveau']]);
        $niveau->filieres()->sync($data['filieres']);
        $niveau->load('filieres');

        return response()->json([
            'message' => 'Niveau créé avec succès.',
            'data' => $niveau,
        ], Response::HTTP_CREATED);
    }

    public function update(Request $request, Niveau $niveau): JsonResponse
    {
        $partiel = $request->isMethod('patch');
        $requis = $partiel ? 'sometimes' : 'required';

        $data = $request->validate([
            'libelle_niveau' => [$requis, 'string', 'max:120'],
            'filieres' => [$requis, 'array'],
            'filieres.*' => ['string', 'exists:filiere,code_filiere'],
        ]);

        if (array_key_exists('libelle_niveau', $data)) {
            $niveau->libelle_niveau = $data['libelle_niveau'];
            $niveau->save();
        }

        if (array_key_exists('filieres', $data)) {
            $niveau->filieres()->sync($data['filieres']);
        }

        $niveau->load('filieres');

        return response()->json([
            'message' => 'Niveau modifié avec succès.',
            'data' => $niveau,
        ]);
    }

    public function destroy(Niveau $niveau): JsonResponse|Response
    {
        if ($niveau->classes()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce niveau : des classes y sont rattachées.',
            ], Response::HTTP_CONFLICT);
        }

        if ($niveau->filieres()->whereHas('ues')->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce niveau : des unités d’enseignement y sont rattachées.',
            ], Response::HTTP_CONFLICT);
        }

        if ($niveau->filieres()->whereHas('evenements')->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce niveau : des événements y sont rattachés.',
            ], Response::HTTP_CONFLICT);
        }

        $niveau->delete();

        return response()->noContent();
    }
}
