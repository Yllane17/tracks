@extends('template.template')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Gestion des classes</h1>
            <p class="text-muted mb-0">Suivez les effectifs et les niveaux associés.</p>
        </div>
        <a href="#creation-classe" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Nouvelle classe</a>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <form method="GET" action="{{ route('classe.index') }}" class="card card-body mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="class-search" class="form-label">Code de classe</label>
                <input id="class-search" type="search" name="search" class="form-control"
                    value="{{ $filters['search'] ?? '' }}" placeholder="Ex. L1-GI-A">
            </div>
            <div class="col-md-5">
                <label for="class-filiere" class="form-label">Filière</label>
                <select id="class-filiere" name="code_filiere" class="form-select">
                    <option value="">Toutes les filières</option>
                    @foreach ($filieres as $filiere)
                        <option value="{{ $filiere->code_filiere }}"
                            @selected(($filters['code_filiere'] ?? '') === $filiere->code_filiere)>
                            {{ $filiere->nom_filiere }} ({{ $filiere->code_filiere }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filtrer</button>
                <a href="{{ route('classe.index') }}" class="btn btn-outline-secondary" aria-label="Effacer les filtres">×</a>
            </div>
        </div>
    </form>

    <div id="creation-classe" class="card mb-4">
        <div class="card-header bg-white"><h2 class="h5 mb-0">Ajouter une classe</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('classe.create') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label for="new-class-code" class="form-label">Code</label>
                    <input id="new-class-code" name="code_classe" class="form-control" maxlength="50"
                        value="{{ old('code_classe') }}" required>
                </div>
                <div class="col-md-3">
                    <label for="new-class-size" class="form-label">Effectif</label>
                    <input id="new-class-size" type="number" name="nb_etudiant" min="1" max="40"
                        class="form-control" value="{{ old('nb_etudiant', 25) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="new-class-level" class="form-label">Niveau</label>
                    <select id="new-class-level" name="id_niveau" class="form-select" required>
                        <option value="">Sélectionner un niveau</option>
                        @foreach ($niveaux as $niveau)
                            <option value="{{ $niveau->id_niveau }}" @selected(old('id_niveau') == $niveau->id_niveau)>
                                {{ $niveau->libelle_niveau }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-primary w-100" type="submit" aria-label="Ajouter"><i class="fa-solid fa-plus"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive card">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Code</th><th>Effectif</th><th>Niveau</th><th>Filières</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($classes as $classe)
                    <tr>
                        <td class="fw-semibold">{{ $classe->code_classe }}</td>
                        <td>
                            <form id="update-class-{{ $loop->index }}" method="POST"
                                action="{{ route('classe.update', $classe->code_classe) }}">
                                @csrf
                                @method('PUT')
                                <input type="number" name="nb_etudiant" min="1" max="40"
                                    class="form-control form-control-sm" value="{{ $classe->nb_etudiant }}"
                                    aria-label="Effectif">
                            </form>
                        </td>
                        <td>
                            <select form="update-class-{{ $loop->index }}" name="id_niveau" class="form-select form-select-sm" required>
                                @foreach ($niveaux as $niveau)
                                    <option value="{{ $niveau->id_niveau }}" @selected($classe->id_niveau == $niveau->id_niveau)>
                                        {{ $niveau->libelle_niveau }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>{{ $classe->niveau?->filieres->pluck('code_filiere')->join(', ') ?: '—' }}</td>
                        <td class="text-nowrap">
                            <button form="update-class-{{ $loop->index }}" class="btn btn-sm btn-outline-primary" title="Enregistrer">
                                <i class="fa-solid fa-floppy-disk"></i>
                            </button>
                            <form method="POST" action="{{ route('classe.delete', $classe->code_classe) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer"
                                    onclick="return confirm('Supprimer cette classe ?')">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucune classe trouvée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-3">{{ $classes->links('pagination::bootstrap-5') }}</div>
@endsection
