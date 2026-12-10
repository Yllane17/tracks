@extends('template.template')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Gestion des filières</h1>
            <p class="text-muted mb-0">Organisez les filières et leur rattachement aux départements.</p>
        </div>
        <a href="#creation-filiere" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Nouvelle filière</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('filiere.index') }}" class="card card-body mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="filiere-search" class="form-label">Nom ou code</label>
                <input id="filiere-search" type="search" name="search" class="form-control"
                    value="{{ $filters['search'] ?? '' }}" placeholder="Ex. Informatique ou GI">
            </div>
            <div class="col-md-5">
                <label for="filiere-department" class="form-label">Département</label>
                <select id="filiere-department" name="id_departement" class="form-select">
                    <option value="">Tous les départements</option>
                    @foreach ($departements as $departement)
                        <option value="{{ $departement->id_departement }}"
                            @selected((string) ($filters['id_departement'] ?? '') === (string) $departement->id_departement)>
                            {{ $departement->nom_departement }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filtrer</button>
                <a href="{{ route('filiere.index') }}" class="btn btn-outline-secondary" aria-label="Effacer les filtres">×</a>
            </div>
        </div>
    </form>

    <div id="creation-filiere" class="card mb-4">
        <div class="card-header bg-white"><h2 class="h5 mb-0">Ajouter une filière</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('filiere.create') }}" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label" for="new-code">Code</label>
                    <input id="new-code" name="code_filiere" class="form-control" maxlength="20"
                        value="{{ old('code_filiere') }}" required>
                    @error('code_filiere', 'ajout')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="new-name">Nom</label>
                    <input id="new-name" name="nom_filiere" class="form-control" maxlength="120"
                        value="{{ old('nom_filiere') }}" required>
                    @error('nom_filiere', 'ajout')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="new-duration">Durée</label>
                    <input id="new-duration" name="duree_filiere" class="form-control" maxlength="120"
                        value="{{ old('duree_filiere') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="new-department">Département</label>
                    <select id="new-department" name="id_departement" class="form-select" required>
                        <option value="">Sélectionner</option>
                        @foreach ($departements as $departement)
                            <option value="{{ $departement->id_departement }}"
                                @selected(old('id_departement') == $departement->id_departement)>
                                {{ $departement->nom_departement }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_departement', 'ajout')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button class="btn btn-primary w-100" type="submit" aria-label="Ajouter"><i class="fa-solid fa-plus"></i></button>
                </div>
                <div class="col-12">
                    <label class="form-label" for="new-description">Description</label>
                    <textarea id="new-description" name="description_filiere" class="form-control" rows="2"
                        maxlength="255">{{ old('description_filiere') }}</textarea>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive card">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Code</th><th>Filière</th><th>Département</th><th>Durée</th><th>Description</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($filieres as $filiere)
                    <tr>
                        <td class="fw-semibold">{{ $filiere->code_filiere }}</td>
                        <td>
                            <form id="update-{{ $loop->index }}" method="POST"
                                action="{{ route('filiere.update', $filiere->code_filiere) }}">
                                @csrf
                                @method('PUT')
                                <input name="nom_filiere" class="form-control form-control-sm"
                                    value="{{ $filiere->nom_filiere }}" required aria-label="Nom de la filière">
                            </form>
                        </td>
                        <td>
                            <select form="update-{{ $loop->index }}" name="id_departement" class="form-select form-select-sm" required>
                                @foreach ($departements as $departement)
                                    <option value="{{ $departement->id_departement }}"
                                        @selected($filiere->id_departement == $departement->id_departement)>
                                        {{ $departement->nom_departement }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td><input form="update-{{ $loop->index }}" name="duree_filiere"
                            class="form-control form-control-sm" value="{{ $filiere->duree_filiere }}" aria-label="Durée"></td>
                        <td><input form="update-{{ $loop->index }}" name="description_filiere"
                            class="form-control form-control-sm" value="{{ $filiere->description_filiere }}" aria-label="Description"></td>
                        <td class="text-nowrap">
                            <button form="update-{{ $loop->index }}" class="btn btn-sm btn-outline-primary" title="Enregistrer">
                                <i class="fa-solid fa-floppy-disk"></i>
                            </button>
                            <form method="POST" action="{{ route('filiere.delete', $filiere->code_filiere) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer"
                                    onclick="return confirm('Supprimer cette filière ?')">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Aucune filière trouvée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-3">{{ $filieres->links('pagination::bootstrap-5') }}</div>
@endsection
