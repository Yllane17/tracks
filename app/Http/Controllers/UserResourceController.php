<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Role;
use App\Models\User;
use App\Services\UserSpreadsheetImporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'id_classe' => ['nullable', 'string', 'exists:classe,code_classe'],
            'code_filiere' => ['nullable', 'string', 'exists:filiere,code_filiere'],
            'search' => ['nullable', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:80'],
        ]);

        $query = User::query()->with(['departement', 'roles']);

        if (! empty($filters['id_classe'])) {
            $query->whereHas('inscriptions.classe', function ($classeQuery) use ($filters) {
                $classeQuery->where('code_classe', $filters['id_classe']);
            });
        }

        if (! empty($filters['code_filiere'])) {
            $query->whereHas('inscriptions.classe.niveau.filieres', function ($filiereQuery) use ($filters) {
                $filiereQuery->where('filiere.code_filiere', $filters['code_filiere']);
            });
        }

        if (! empty($filters['search'])) {
            $query->where(function ($userQuery) use ($filters) {
                $search = '%'.$filters['search'].'%';
                $userQuery->where('name_user', 'like', $search)
                    ->orWhere('last_name_user', 'like', $search)
                    ->orWhere('email', 'like', $search)
                    ->orWhere('matricule', 'like', $search);
            });
        }

        if (! empty($filters['role'])) {
            $query->whereHas('roles', function ($roleQuery) use ($filters) {
                $roleQuery->where('libelle', 'like', '%'.$filters['role'].'%');
            });
        }

        $users = $query->orderBy('name_user')->paginate(15)->withQueryString();
        $departements = Departement::orderBy('nom_departement')->get();
        $roles = Role::orderBy('libelle')->get();
        $classes = Classe::orderBy('code_classe')->get();
        $filieres = Filiere::orderBy('nom_filiere')->get();

        return view('administration.user', compact('users', 'departements', 'roles', 'classes', 'filieres', 'filters'));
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
        $data = $request->validateWithBag('ajout', array_merge($this->regles(), [
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]));

        $data['password'] = Hash::make($data['password']);
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $user = User::create($data);
        $user->roles()->sync($roles);

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur ajouté avec succès.');
    }

    public function import(Request $request, UserSpreadsheetImporter $importer)
    {
        $validated = $request->validate([
            'fichier' => ['required', 'file', 'mimes:xlsx,csv', 'max:10240'],
        ]);

        $total = $importer->import($validated['fichier']);

        return redirect()->route('users.index')
            ->with('success', "{$total} utilisateur(s) importé(s) avec succès.");
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load(['departement', 'roles', 'inscriptions']);

        return view('administration.user_show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validateWithBag('edition', array_merge($this->regles($user), [
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]));

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $user->update($data);
        $user->roles()->sync($roles);

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->inscriptions()->exists()) {
            return redirect()->route('users.index')
                ->with('error', 'Impossible de supprimer cet utilisateur : des inscriptions y sont rattachées.');
        }

        if ($user->seances()->exists()) {
            return redirect()->route('users.index')
                ->with('error', 'Impossible de supprimer cet utilisateur : des séances y sont rattachées.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    private function regles(?User $user = null): array
    {
        return [
            'name_user' => ['required', 'string', 'max:120'],
            'last_name_user' => ['nullable', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:190',
                Rule::unique('users', 'email')->ignore($user?->id_user, 'id_user'),
            ],
            'matricule' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'matricule')->ignore($user?->id_user, 'id_user'),
            ],
            'phone_number' => ['required', 'string', 'max:20'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'sexe' => ['required', Rule::in(['M', 'F'])],
            'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:role,id_role'],
        ];
    }
}
