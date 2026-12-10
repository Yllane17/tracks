<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DepartementResourceController extends Controller
{
   
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
        ]);
        $departments = Departement::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search) {
                $query->where(function (Builder $nestedQuery) use ($search) {
                    $nestedQuery->where('nom_departement', 'like', '%'.$search.'%')
                        ->orWhere('sigle_departement', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('nom_departement')
            ->paginate(15)
            ->withQueryString();

        return view('administration.departement', compact('departments', 'filters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validation des donnees
        $data = $request->validateWithBag('ajout', $this->regles());

        // upload du logo dans storage/app/public/logo, nomme d'apres le sigle
        if ($request->hasFile('logo_departement')) {
            $data['logo_departement'] = $this->stockerLogo(
                $request->file('logo_departement'),
                $data['sigle_departement']
            );
        }

        // enregistrement
        Departement::create($data);

        // redirection de la page
        return redirect()->route('departement.index')
            ->with('success', 'Département ajouté avec succès.');
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }


    public function update(Request $request, Departement $departement)
    {
        $data = $request->validateWithBag('edition', $this->regles($departement));
        $ancienLogo = $departement->logo_departement;

        if ($request->hasFile('logo_departement')) {
            $data['logo_departement'] = $this->stockerLogo(
                $request->file('logo_departement'),
                $data['sigle_departement']
            );
        } else {
            unset($data['logo_departement']);
        }

        $departement->update($data);
        if ($request->hasFile('logo_departement') && $ancienLogo) {
            Storage::disk('public')->delete($ancienLogo);
        }

        return redirect()->route('departement.index')
            ->with('success', 'Département modifié avec succès.');
    }


    public function destroy(Departement $departement)
    {
        if ($departement->users()->exists()) {
            return redirect()->route('departement.index')->with('error', 'Impossible de supprimer ce departement : des utilisateurs y sont rattachés.');
        }
        if ($departement->filieres()->exists()) {
            return redirect()->route('departement.index')->with('error', 'Impossible de supprimer ce departement : des filieres y aont rattachées.');
        }

        $logo = $departement->logo_departement;
        $departement->delete();
        if ($logo) {
            Storage::disk('public')->delete($logo);
        }

        return redirect()->route('departement.index')->with('success', 'Département supprimé avec succès.');
    }


    private function cheminLogo(string $sigle, string $extension): string
    {
        $nom = preg_replace('/[^A-Za-z0-9_-]/', '_', trim($sigle));


        if ($nom === '' || $nom === null) {
            $nom = 'logo_'.uniqid();
        }

        return 'logo/'.$nom.'.'.strtolower($extension);
    }

    private function stockerLogo(UploadedFile $fichier, string $sigle): string
    {
        $chemin = $this->cheminLogo($sigle, $fichier->getClientOriginalExtension());

        return $fichier->storeAs(dirname($chemin), basename($chemin), 'public');
    }


    private function regles(?Departement $departement = null): array
    {
        $sigleObligatoire = 'required';

        return [
            'nom_departement' => ['required', 'string', 'max:120'],
            'sigle_departement' => [
                $sigleObligatoire,
                'string',
                'max:20',
                Rule::unique('departement', 'sigle_departement')
                    ->ignore($departement?->id_departement, 'id_departement'),
            ],
            'description_departement' => ['nullable', 'string', 'max:255'],
            'logo_departement' => ['nullable', 'image', 'mimes:jpeg,png,gif,webp', 'max:2048'],
        ];
    }
}
