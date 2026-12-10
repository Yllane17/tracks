@extends('template.template')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Gestion des départements</h1>
            <p class="text-muted mb-0">Les départements regroupent les filières et les utilisateurs.</p>
        </div>
        <a href="#creation-departement" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Nouveau département
        </a>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <form method="GET" action="{{ route('departement.index') }}" class="card card-body mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-9">
                <label for="department-search" class="form-label">Nom ou sigle</label>
                <input id="department-search" type="search" name="search" class="form-control"
                    value="{{ $filters['search'] ?? '' }}" placeholder="Rechercher un département">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Rechercher</button>
                <a class="btn btn-outline-secondary" href="{{ route('departement.index') }}">Effacer</a>
            </div>
        </div>
    </form>

    <div id="creation-departement" class="card mb-4">
        <div class="card-header bg-white"><h2 class="h5 mb-0">Ajouter un département</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('departement.create') }}" enctype="multipart/form-data" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label" for="new-department-name">Nom</label>
                    <input id="new-department-name" name="nom_departement" class="form-control" maxlength="120"
                        value="{{ old('nom_departement') }}" required>
                    @error('nom_departement', 'ajout')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="new-department-sigle">Sigle</label>
                    <input id="new-department-sigle" name="sigle_departement" class="form-control" maxlength="20"
                        value="{{ old('sigle_departement') }}" required>
                    @error('sigle_departement', 'ajout')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="new-department-description">Description</label>
                    <input id="new-department-description" name="description_departement" class="form-control"
                        maxlength="255" value="{{ old('description_departement') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="new-department-logo">Logo</label>
                    <input id="new-department-logo" type="file" name="logo_departement" class="form-control"
                        accept=".jpg,.jpeg,.png,.gif,.webp">
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Ajouter le département</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive card">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Département</th><th>Sigle</th><th>Description</th><th>Logo</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($departments as $departement)
                    <tr>
                        <td>
                            <form id="update-department-{{ $loop->index }}" method="POST"
                                action="{{ route('departement.update', $departement) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <input name="nom_departement" class="form-control form-control-sm"
                                    value="{{ $departement->nom_departement }}" required aria-label="Nom du département">
                            </form>
                        </td>
                        <td><input form="update-department-{{ $loop->index }}" name="sigle_departement"
                            class="form-control form-control-sm" value="{{ $departement->sigle_departement }}"
                            required aria-label="Sigle"></td>
                        <td><input form="update-department-{{ $loop->index }}" name="description_departement"
                            class="form-control form-control-sm" value="{{ $departement->description_departement }}"
                            aria-label="Description"></td>
                        <td>
                            @if ($departement->logo_departement)
                                <img src="{{ asset('storage/'.$departement->logo_departement) }}"
                                    alt="Logo {{ $departement->nom_departement }}" width="42" height="42" class="object-fit-contain">
                            @endif
                            <input form="update-department-{{ $loop->index }}" type="file" name="logo_departement"
                                class="form-control form-control-sm mt-1" accept=".jpg,.jpeg,.png,.gif,.webp"
                                aria-label="Remplacer le logo">
                        </td>
                        <td class="text-nowrap">
                            <button form="update-department-{{ $loop->index }}" class="btn btn-sm btn-outline-primary"
                                title="Enregistrer"><i class="fa-solid fa-floppy-disk"></i></button>
                            <form method="POST" action="{{ route('departement.delete', $departement) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer"
                                    onclick="return confirm('Supprimer ce département ?')">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucun département trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-3">{{ $departments->links('pagination::bootstrap-5') }}</div>
@endsection
