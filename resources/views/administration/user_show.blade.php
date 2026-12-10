@extends('template.template')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Fiche utilisateur</h2>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Retour</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nom</dt>
                <dd class="col-sm-9">{{ $user->name_user }} {{ $user->last_name_user }}</dd>
                <dt class="col-sm-3">Matricule</dt>
                <dd class="col-sm-9">{{ $user->matricule }}</dd>
                <dt class="col-sm-3">E-mail</dt>
                <dd class="col-sm-9">{{ $user->email }}</dd>
                <dt class="col-sm-3">Téléphone</dt>
                <dd class="col-sm-9">{{ $user->phone_number }}</dd>
                <dt class="col-sm-3">Département</dt>
                <dd class="col-sm-9">{{ $user->departement->nom_departement }}</dd>
                <dt class="col-sm-3">Rôles</dt>
                <dd class="col-sm-9">{{ $user->roles->pluck('libelle')->join(', ') ?: 'Aucun rôle' }}</dd>
            </dl>
        </div>
    </div>

    <h4>Inscriptions</h4>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Classe</th>
                    <th>Date</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($user->inscriptions as $inscription)
                    <tr>
                        <td>{{ $inscription->code_classe }}</td>
                        <td>{{ $inscription->date_inscription }}</td>
                        <td>{{ $inscription->statut_inscription }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucune inscription.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
