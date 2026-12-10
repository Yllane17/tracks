<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Filiere;
use App\Models\Niveau;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClasseResourceController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'code_filiere' => ['nullable', 'string', 'exists:filiere,code_filiere'],
            'search' => ['nullable', 'string', 'max:120'],
        ]);

        $classes = Classe::query()
            ->with(['niveau.filieres'])
            ->when($filters['code_filiere'] ?? null, function ($query, $codeFiliere) {
                $query->whereHas('niveau.filieres', fn ($filiereQuery) => $filiereQuery->where('filiere.code_filiere', $codeFiliere));
            })
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('code_classe', 'like', '%'.$search.'%'))
            ->orderBy('code_classe')
            ->paginate(15)
            ->withQueryString();

        $niveaux = Niveau::orderBy('libelle_niveau')->get();
        $filieres = Filiere::orderBy('nom_filiere')->get();

        return view('administration.classe', compact('classes', 'niveaux', 'filieres', 'filters'));
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('ajout', [
            'code_classe' => ['required', 'string', 'max:50', Rule::unique('classe', 'code_classe')],
            'nb_etudiant' => ['required', 'integer', 'min:1', 'max:40'],
            'id_niveau' => ['required', 'integer', 'exists:niveau,id_niveau'],
        ]);

        Classe::create($data);

        return redirect()->route('classe.index')->with('success', 'Classe ajoutée avec succès.');
    }

    public function update(Request $request, Classe $classe)
    {
        $data = $request->validateWithBag('edition', [
            'nb_etudiant' => ['required', 'integer', 'min:1', 'max:40'],
            'id_niveau' => ['required', 'integer', 'exists:niveau,id_niveau'],
        ]);

        $classe->update($data);

        return redirect()->route('classe.index')->with('success', 'Classe modifiée avec succès.');
    }

    public function destroy(Classe $classe)
    {
        if ($classe->inscriptions()->exists()) {
            return redirect()->route('classe.index')
                ->with('error', 'Impossible de supprimer cette classe : des inscriptions y sont rattachées.');
        }

        $classe->delete();

        return redirect()->route('classe.index')->with('success', 'Classe supprimée avec succès.');
    }
}
