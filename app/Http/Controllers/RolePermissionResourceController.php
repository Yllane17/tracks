<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RolePermissionResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::orderBy('libelle')->paginate(10, ['*'], 'roles_page');
        $permissions = Permission::orderBy('libelle_permission')->paginate(10, ['*'], 'permissions_page');

        return view('Utilisateur/rolePermission', compact('roles', 'permissions'));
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
        $type = $request->validate(['type' => ['required', 'in:role,permission']])['type'];

        if ($type === 'role') {
            $data = $request->validateWithBag('ajout', [
                'libelle' => ['required', 'string', 'max:255', 'unique:role,libelle'],
            ]);
            Role::create($data);
        } else {
            $data = $request->validateWithBag('ajout', [
                'libelle_permission' => ['required', 'string', 'max:255', 'unique:permission,libelle_permission'],
            ]);
            Permission::create($data);
        }

        return redirect()->route('rolePermission.index')->with('success', 'Élément ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function update(Request $request, string $rolePermission)
    {
        $type = $request->validate(['type' => ['required', 'in:role,permission']])['type'];

        if ($type === 'role') {
            $role = Role::findOrFail($rolePermission);
            $data = $request->validateWithBag('edition', [
                'libelle' => ['required', 'string', 'max:255', Rule::unique('role', 'libelle')->ignore($role->id_role, 'id_role')],
            ]);
            $role->update($data);
        } else {
            $permission = Permission::findOrFail($rolePermission);
            $data = $request->validateWithBag('edition', [
                'libelle_permission' => ['required', 'string', 'max:255', Rule::unique('permission', 'libelle_permission')->ignore($permission->id_permission, 'id_permission')],
            ]);
            $permission->update($data);
        }

        return redirect()->route('rolePermission.index')->with('success', 'Élément modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $rolePermission)
    {
        $type = $request->validate(['type' => ['required', 'in:role,permission']])['type'];

        if ($type === 'role') {
            Role::findOrFail($rolePermission)->delete();
        } else {
            Permission::findOrFail($rolePermission)->delete();
        }

        return redirect()->route('rolePermission.index')->with('success', 'Élément supprimé avec succès.');
    }
}
