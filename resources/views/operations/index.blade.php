@extends('template.template')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Gestion — {{ $definition['title'] }}</h1>
            <p class="text-muted mb-0">Les informations sont contrôlées selon leurs relations et règles métier.</p>
        </div>
        <a href="#creation" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Ajouter</a>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <form method="GET" action="{{ route('operations.index', $module) }}" class="card card-body mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-9">
                <label for="module-search" class="form-label">Rechercher</label>
                <input id="module-search" type="search" name="search" class="form-control"
                    value="{{ $filters['search'] ?? '' }}" placeholder="Saisir un terme">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Rechercher</button>
                <a class="btn btn-outline-secondary" href="{{ route('operations.index', $module) }}">Effacer</a>
            </div>
        </div>
    </form>

    <section id="creation" class="card mb-4">
        <div class="card-header bg-white"><h2 class="h5 mb-0">Nouvel enregistrement</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('operations.store', $module) }}" class="row g-3">
                @csrf
                @foreach ($definition['fields'] as $field)
                    @php($fieldOptions = $options[$field['name']] ?? [])
                    <div class="{{ in_array($field['type'], ['textarea', 'multiselect'], true) ? 'col-12' : 'col-md-6 col-xl-4' }}">
                        <label class="form-label" for="new-{{ $field['name'] }}">{{ $field['label'] }}</label>
                        @if ($field['type'] === 'textarea')
                            <textarea id="new-{{ $field['name'] }}" name="{{ $field['name'] }}" class="form-control"
                                rows="2" required>{{ old($field['name']) }}</textarea>
                        @elseif (in_array($field['type'], ['select', 'multiselect'], true))
                            <select id="new-{{ $field['name'] }}" name="{{ $field['name'] }}{{ $field['type'] === 'multiselect' ? '[]' : '' }}"
                                class="form-select" @if ($field['type'] === 'multiselect') multiple size="4" @endif required>
                                @if ($field['type'] === 'select')
                                    <option value="">Sélectionner</option>
                                @endif
                                @foreach ($fieldOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(collect(old($field['name'], []))->contains((string) $value))>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($field['type'] === 'multiselect')
                                <div class="form-text">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs destinataires.</div>
                            @endif
                        @else
                            <input id="new-{{ $field['name'] }}" type="{{ $field['type'] }}" name="{{ $field['name'] }}"
                                class="form-control" value="{{ old($field['name']) }}"
                                @if ($field['type'] === 'number') min="0" @endif required>
                        @endif
                        @error($field['name'])<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                <div class="col-12"><button class="btn btn-primary" type="submit">Ajouter</button></div>
            </form>
        </div>
    </section>

    <div class="table-responsive card">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    @foreach ($definition['fields'] as $field)<th>{{ $field['label'] }}</th>@endforeach
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $record)
                    @php
                        $recordValues = (array) $record;
                        $recordKey = $definition['key'] === null
                            ? implode('~', [$recordValues['id_user'], $recordValues['code_ec'], $recordValues['type_cours']])
                            : (string) $recordValues[$definition['key']];
                        if ($module === 'notifications') {
                            $recordValues['recipient_ids'] = $recipientsByRecord[$recordValues['id_notif']] ?? [];
                        }
                    @endphp
                    <tr>
                        @foreach ($definition['fields'] as $field)
                            @php($fieldOptions = $options[$field['name']] ?? [])
                            <td>
                                @if ($module === 'affectations' && in_array($field['name'], ['id_user', 'code_ec', 'type_cours'], true))
                                    {{ $fieldOptions[(string) $recordValues[$field['name']]] ?? $recordValues[$field['name']] }}
                                    <input type="hidden" form="update-{{ $loop->parent->index }}" name="{{ $field['name'] }}"
                                        value="{{ $recordValues[$field['name']] }}">
                                @elseif (in_array($field['type'], ['select', 'multiselect'], true))
                                    <select form="update-{{ $loop->parent->index }}"
                                        name="{{ $field['name'] }}{{ $field['type'] === 'multiselect' ? '[]' : '' }}"
                                        class="form-select form-select-sm"
                                        @if ($field['type'] === 'multiselect') multiple size="3" @endif required>
                                        @foreach ($fieldOptions as $value => $label)
                                            <option value="{{ $value }}"
                                                @selected(collect($recordValues[$field['name']] ?? [])->contains((string) $value)
                                                    || (string) ($recordValues[$field['name']] ?? '') === (string) $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                @elseif ($field['type'] === 'textarea')
                                    <textarea form="update-{{ $loop->parent->index }}" name="{{ $field['name'] }}"
                                        class="form-control form-control-sm" rows="2" required>{{ $recordValues[$field['name']] }}</textarea>
                                @else
                                    <input form="update-{{ $loop->parent->index }}" type="{{ $field['type'] }}"
                                        name="{{ $field['name'] }}" class="form-control form-control-sm"
                                        value="{{ $recordValues[$field['name']] }}"
                                        @if ($definition['key'] === $field['name']) readonly @endif
                                        @if ($field['type'] === 'number') min="0" @endif required>
                                @endif
                            </td>
                        @endforeach
                        <td class="text-nowrap">
                            <form id="update-{{ $loop->index }}" method="POST"
                                action="{{ route('operations.update', [$module, $recordKey]) }}">
                                @csrf
                                @method('PUT')
                            </form>
                            <button form="update-{{ $loop->index }}" class="btn btn-sm btn-outline-primary" title="Enregistrer">
                                <i class="fa-solid fa-floppy-disk"></i>
                            </button>
                            <form method="POST" action="{{ route('operations.destroy', [$module, $recordKey]) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer"
                                    onclick="return confirm('Confirmer la suppression ?')">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($definition['fields']) + 1 }}" class="text-center text-muted py-4">Aucun enregistrement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-3">{{ $records->links('pagination::bootstrap-5') }}</div>
@endsection
