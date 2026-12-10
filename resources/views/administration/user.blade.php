@extends('template.template')

@section('content')
    <section class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des utilisateurs</h2>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalImport">
                <i class="fa-solid fa-file-import"></i> Importer Excel
            </button>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreation">
                <i class="fa-solid fa-plus"></i> Ajouter
            </button>
        </div>
    </section>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <p class="mb-1">Vérifie les informations saisies :</p>
            <ul class="mb-0">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('users.index') }}" class="card card-body mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="filterSearch" class="form-label">Recherche</label>
                <input id="filterSearch" type="search" name="search" class="form-control"
                    value="{{ $filters['search'] ?? '' }}" placeholder="Nom, e-mail ou matricule">
            </div>
            <div class="col-md-3">
                <label for="filterRole" class="form-label">Rôle</label>
                <select id="filterRole" name="role" class="form-select">
                    <option value="">Tous les rôles</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->libelle }}" @selected(($filters['role'] ?? '') === $role->libelle)>
                            {{ $role->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterClass" class="form-label">Classe</label>
                <select id="filterClass" name="id_classe" class="form-select">
                    <option value="">Toutes les classes</option>
                    @foreach ($classes as $classe)
                        <option value="{{ $classe->code_classe }}"
                            @selected(($filters['id_classe'] ?? '') === $classe->code_classe)>
                            {{ $classe->code_classe }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterFiliere" class="form-label">Filière</label>
                <select id="filterFiliere" name="code_filiere" class="form-select">
                    <option value="">Toutes les filières</option>
                    @foreach ($filieres as $filiere)
                        <option value="{{ $filiere->code_filiere }}"
                            @selected(($filters['code_filiere'] ?? '') === $filiere->code_filiere)>
                            {{ $filiere->nom_filiere }} ({{ $filiere->code_filiere }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filtrer</button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Effacer</a>
            </div>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <p class="text-muted mb-0">
            {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} sur {{ $users->total() }} utilisateur(s)
        </p>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle table-bordered">
            <thead class="table-light">
                <tr>
                    <th>N°</th>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>E-mail</th>
                    <th>Département</th>
                    <th>Rôles</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->matricule }}</td>
                        <td>{{ $user->name_user }} {{ $user->last_name_user }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->departement->nom_departement ?? '—' }}</td>
                        <td>{{ $user->roles->pluck('libelle')->join(', ') ?: 'Aucun rôle' }}</td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-info" href="{{ route('users.show', $user) }}" title="Voir">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                data-bs-target="#modalEdition{{ $user->id_user }}" title="Modifier">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                data-bs-target="#modalSuppression{{ $user->id_user }}" title="Supprimer">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Aucun utilisateur enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-3">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>

    <div class="modal fade" id="modalImport" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="{{ route('users.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Importer des utilisateurs</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <label for="userSpreadsheet" class="form-label">Fichier Excel ou CSV</label>
                    <input id="userSpreadsheet" type="file" name="fichier" class="form-control"
                        accept=".xlsx,.csv" required>
                    <p class="form-text mb-0">
                        Colonnes requises : name_user, email, matricule, phone_number, date_of_birth,
                        sexe (M/F), id_departement et password. 2 000 lignes maximum.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Importer</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalCreation" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un utilisateur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    @include('administration.partials.user_fields', [
                        'prefix' => 'creation',
                        'user' => null,
                        'departements' => $departements,
                        'roles' => $roles,
                    ])
                    <div class="col-md-6">
                        <label class="form-label">Mot de passe *</label>
                        <input type="password" name="password" class="form-control" minlength="8" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirmation *</label>
                        <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>

    @foreach ($users as $user)
        <div class="modal fade" id="modalEdition{{ $user->id_user }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form class="modal-content" method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Modifier l'utilisateur</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        @include('administration.partials.user_fields', [
                            'prefix' => 'edition' . $user->id_user,
                            'user' => $user,
                            'departements' => $departements,
                            'roles' => $roles,
                        ])
                        <div class="col-md-6">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control" minlength="8"
                                placeholder="Laisser vide pour ne pas changer">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirmation</label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="8">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-warning">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="modalSuppression{{ $user->id_user }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" method="POST" action="{{ route('users.destroy', $user) }}">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous supprimer <strong>{{ $user->name_user }} {{ $user->last_name_user }}</strong> ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
