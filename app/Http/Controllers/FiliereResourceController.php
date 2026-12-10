<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FiliereResourceController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'id_departement' => ['nullable', 'integer', 'exists:departement,id_departement'],
            'search' => ['nullable', 'string', 'max:120'],
        ]);

        $filieres = Filiere::query()
            ->with('departement')
            ->when($filters['id_departement'] ?? null, fn ($query, $id) => $query->where('id_departement', $id))
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($nestedQuery) use ($search) {
                    $nestedQuery->where('nom_filiere', 'like', '%'.$search.'%')
                        ->orWhere('code_filiere', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('nom_filiere')
            ->paginate(15)
            ->withQueryString();

        $departements = Departement::orderBy('nom_departement')->get();

        return view('administration.filiere', compact('filieres', 'departements', 'filters'));
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('ajout', [
            'code_filiere' => ['required', 'string', 'max:20', Rule::unique('filiere', 'code_filiere')],
            'nom_filiere' => ['required', 'string', 'max:120'],
            'description_filiere' => ['nullable', 'string', 'max:255'],
            'duree_filiere' => ['nullable', 'string', 'max:120'],
            'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
        ]);

        Filiere::create($data);

        return redirect()->route('filiere.index')->with('success', 'Filière ajoutée avec succès.');
    }

    public function update(Request $request, Filiere $filiere)
    {
        $data = $request->validateWithBag('edition', [
            'nom_filiere' => ['required', 'string', 'max:120'],
            'description_filiere' => ['nullable', 'string', 'max:255'],
            'duree_filiere' => ['nullable', 'string', 'max:120'],
            'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
        ]);

        $filiere->update($data);

        return redirect()->route('filiere.index')->with('success', 'Filière modifiée avec succès.');
    }

    public function destroy(Filiere $filiere)
    {
        if ($filiere->ues()->exists() || $filiere->evenements()->exists()) {
            return redirect()->route('filiere.index')
                ->with('error', 'Impossible de supprimer cette filière : des cours ou événements y sont rattachés.');
        }

        $filiere->delete();

        return redirect()->route('filiere.index')->with('success', 'Filière supprimée avec succès.');
    }
}
