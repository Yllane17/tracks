<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}_name_user">Nom *</label>
    <input id="{{ $prefix }}_name_user" type="text" name="name_user" class="form-control"
        value="{{ old('name_user', $user?->name_user) }}" maxlength="120" required>
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}_last_name_user">Prénom</label>
    <input id="{{ $prefix }}_last_name_user" type="text" name="last_name_user" class="form-control"
        value="{{ old('last_name_user', $user?->last_name_user) }}" maxlength="120">
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}_email">E-mail *</label>
    <input id="{{ $prefix }}_email" type="email" name="email" class="form-control"
        value="{{ old('email', $user?->email) }}" maxlength="190" required>
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}_matricule">Matricule *</label>
    <input id="{{ $prefix }}_matricule" type="text" name="matricule" class="form-control"
        value="{{ old('matricule', $user?->matricule) }}" maxlength="30" required>
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}_phone_number">Téléphone *</label>
    <input id="{{ $prefix }}_phone_number" type="text" name="phone_number" class="form-control"
        value="{{ old('phone_number', $user?->phone_number) }}" maxlength="20" required>
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}_date_of_birth">Date de naissance *</label>
    <input id="{{ $prefix }}_date_of_birth" type="date" name="date_of_birth" class="form-control"
        value="{{ old('date_of_birth', $user?->date_of_birth?->format('Y-m-d')) }}" required>
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}_sexe">Sexe *</label>
    <select id="{{ $prefix }}_sexe" name="sexe" class="form-select" required>
        <option value="">Sélectionner</option>
        <option value="M" @selected(old('sexe', $user?->sexe) === 'M')>Masculin</option>
        <option value="F" @selected(old('sexe', $user?->sexe) === 'F')>Féminin</option>
    </select>
</div>
<div class="col-md-6">
    <label class="form-label" for="{{ $prefix }}_id_departement">Département *</label>
    <select id="{{ $prefix }}_id_departement" name="id_departement" class="form-select" required>
        <option value="">Sélectionner</option>
        @foreach ($departements as $departement)
            <option value="{{ $departement->id_departement }}"
                @selected(old('id_departement', $user?->id_departement) == $departement->id_departement)>
                {{ $departement->nom_departement }}
            </option>
        @endforeach
    </select>
</div>
<div class="col-12">
    <label class="form-label" for="{{ $prefix }}_roles">Rôles</label>
    <select id="{{ $prefix }}_roles" name="roles[]" class="form-select" multiple>
        @foreach ($roles as $role)
            <option value="{{ $role->id_role }}"
                @selected(in_array($role->id_role, old('roles', $user?->roles->pluck('id_role')->all() ?? [])))>
                {{ $role->libelle }}
            </option>
        @endforeach
    </select>
</div>
