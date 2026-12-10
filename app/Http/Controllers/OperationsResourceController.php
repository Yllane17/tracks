<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OperationsResourceController extends Controller
{
    private const DEFINITIONS = [
        'annees' => [
            'title' => 'Années académiques',
            'table' => 'annee_academique',
            'key' => 'id_annee',
            'sort' => 'date_debut_annee_academique',
            'search' => ['libelle_annee_academique'],
            'fields' => [
                ['name' => 'libelle_annee_academique', 'label' => 'Libellé', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                ['name' => 'date_debut_annee_academique', 'label' => 'Date de début', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'date_fin_annee_academique', 'label' => 'Date de fin', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'statut', 'label' => 'Statut', 'type' => 'select', 'options' => 'statuts_annee', 'rules' => ['required', 'in:actif,inactif']],
            ],
        ],
        'semestres' => [
            'title' => 'Semestres',
            'table' => 'semestre',
            'key' => 'id_sem',
            'sort' => 'id_annee',
            'search' => [],
            'fields' => [
                ['name' => 'nbre_sem', 'label' => 'Numéro', 'type' => 'number', 'rules' => ['required', 'integer', 'between:1,2']],
                ['name' => 'id_annee', 'label' => 'Année académique', 'type' => 'select', 'options' => 'annees', 'rules' => ['required', 'integer', 'exists:annee_academique,id_annee']],
            ],
        ],
        'ues' => [
            'title' => 'Unités d’enseignement (UE)',
            'table' => 'ue',
            'key' => 'code_ue',
            'sort' => 'code_ue',
            'search' => ['code_ue', 'libelle_ue'],
            'fields' => [
                ['name' => 'code_ue', 'label' => 'Code UE', 'type' => 'text', 'rules' => ['required', 'string', 'alpha_dash', 'max:10']],
                ['name' => 'libelle_ue', 'label' => 'Libellé', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                ['name' => 'nbre_credit', 'label' => 'Crédits', 'type' => 'number', 'rules' => ['required', 'integer', 'min:1']],
                ['name' => 'type_ue', 'label' => 'Type', 'type' => 'select', 'options' => 'types_ue', 'rules' => ['required', 'in:fondamentale,optionnelle,transversale']],
                ['name' => 'code_filiere', 'label' => 'Filière', 'type' => 'select', 'options' => 'filieres', 'rules' => ['required', 'exists:filiere,code_filiere']],
            ],
        ],
        'affectations' => [
            'title' => 'Affectations des enseignants',
            'table' => 'enseigner',
            'key' => null,
            'sort' => 'code_ec',
            'search' => ['code_ec', 'type_cours'],
            'fields' => [
                ['name' => 'id_user', 'label' => 'Enseignant', 'type' => 'select', 'options' => 'enseignants', 'rules' => ['required', 'integer', 'exists:users,id_user']],
                ['name' => 'code_ec', 'label' => 'Élément constitutif', 'type' => 'select', 'options' => 'ecs', 'rules' => ['required', 'exists:ec,code_ec']],
                ['name' => 'type_cours', 'label' => 'Type de cours', 'type' => 'select', 'options' => 'types_cours', 'rules' => ['required', 'in:CM,TD,TP']],
                ['name' => 'vol_attribue', 'label' => 'Volume attribué (h)', 'type' => 'number', 'rules' => ['required', 'integer', 'min:1']],
            ],
        ],
        'ecs' => [
            'title' => 'Éléments constitutifs (EC)',
            'table' => 'ec',
            'key' => 'code_ec',
            'sort' => 'code_ec',
            'search' => ['code_ec', 'libelle_ec'],
            'fields' => [
                ['name' => 'code_ec', 'label' => 'Code EC', 'type' => 'text', 'rules' => ['required', 'string', 'alpha_dash', 'max:10']],
                ['name' => 'libelle_ec', 'label' => 'Libellé', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                ['name' => 'nbre_credit', 'label' => 'Crédits', 'type' => 'number', 'rules' => ['required', 'integer', 'min:1']],
                ['name' => 'nbre_heure', 'label' => 'Volume total (h)', 'type' => 'number', 'rules' => ['required', 'integer', 'min:1']],
                ['name' => 'heure_tcm', 'label' => 'Heures CM', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0']],
                ['name' => 'heure_td', 'label' => 'Heures TD', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0']],
                ['name' => 'heure_tp', 'label' => 'Heures TP', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0']],
                ['name' => 'code_ue', 'label' => 'UE', 'type' => 'select', 'options' => 'ues', 'rules' => ['required', 'exists:ue,code_ue']],
                ['name' => 'code_filiere', 'label' => 'Filière', 'type' => 'select', 'options' => 'filieres', 'rules' => ['required', 'exists:filiere,code_filiere']],
                ['name' => 'description_ec', 'label' => 'Description', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            ],
        ],
        'tranches' => [
            'title' => 'Tranches horaires',
            'table' => 'tranche',
            'key' => 'id_tranche',
            'sort' => 'heure_debut',
            'search' => ['libelle_tranche'],
            'fields' => [
                ['name' => 'libelle_tranche', 'label' => 'Libellé', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                ['name' => 'heure_debut', 'label' => 'Début', 'type' => 'time', 'rules' => ['required', 'date_format:H:i']],
                ['name' => 'heure_fin', 'label' => 'Fin', 'type' => 'time', 'rules' => ['required', 'date_format:H:i']],
                ['name' => 'duree_tranche', 'label' => 'Durée (heures)', 'type' => 'number', 'rules' => ['required', 'integer', 'min:1']],
            ],
        ],
        'salles' => [
            'title' => 'Salles',
            'table' => 'salle',
            'key' => 'id_salle',
            'sort' => 'libelle_salle',
            'search' => ['libelle_salle', 'batiment'],
            'fields' => [
                ['name' => 'libelle_salle', 'label' => 'Nom de la salle', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
                ['name' => 'nbre_place', 'label' => 'Places', 'type' => 'number', 'rules' => ['required', 'integer', 'min:1']],
                ['name' => 'batiment', 'label' => 'Bâtiment', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ],
        ],
        'edt' => [
            'title' => 'Emplois du temps',
            'table' => 'edt',
            'key' => 'id_edt',
            'sort' => 'date_debut',
            'search' => ['code_classe', 'statut'],
            'fields' => [
                ['name' => 'code_classe', 'label' => 'Classe', 'type' => 'select', 'options' => 'classes', 'rules' => ['required', 'exists:classe,code_classe']],
                ['name' => 'date_debut', 'label' => 'Date de début', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'date_fin', 'label' => 'Date de fin', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'statut', 'label' => 'Statut', 'type' => 'select', 'options' => 'statuts_edt', 'rules' => ['required', 'in:actif,en attente']],
            ],
        ],
        'seances' => [
            'title' => 'Séances',
            'table' => 'seance',
            'key' => 'id_seance',
            'sort' => 'date',
            'search' => ['libelle_seance', 'statut'],
            'fields' => [
                ['name' => 'libelle_seance', 'label' => 'Libellé', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'id_edt', 'label' => 'Emploi du temps', 'type' => 'select', 'options' => 'edts', 'rules' => ['required', 'integer', 'exists:edt,id_edt']],
                ['name' => 'id_tranche', 'label' => 'Tranche horaire', 'type' => 'select', 'options' => 'tranches', 'rules' => ['required', 'integer', 'exists:tranche,id_tranche']],
                ['name' => 'id_salle', 'label' => 'Salle', 'type' => 'select', 'options' => 'salles', 'rules' => ['required', 'integer', 'exists:salle,id_salle']],
                ['name' => 'id_user', 'label' => 'Enseignant', 'type' => 'select', 'options' => 'enseignants', 'rules' => ['required', 'integer', 'exists:users,id_user']],
                ['name' => 'code_ec', 'label' => 'EC', 'type' => 'select', 'options' => 'ecs', 'rules' => ['required', 'exists:ec,code_ec']],
                ['name' => 'statut', 'label' => 'Statut', 'type' => 'select', 'options' => 'statuts_seance', 'rules' => ['required', 'in:en cours,validÃ©,facturÃ©']],
            ],
        ],
        'evenements' => [
            'title' => 'Événements',
            'table' => 'evenement',
            'key' => 'id_eve',
            'sort' => 'date_debut',
            'search' => ['libelle_eve'],
            'fields' => [
                ['name' => 'libelle_eve', 'label' => 'Libellé', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
                ['name' => 'date_debut', 'label' => 'Date de début', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'date_fin', 'label' => 'Date de fin', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'code_filiere', 'label' => 'Filière', 'type' => 'select', 'options' => 'filieres', 'rules' => ['required', 'exists:filiere,code_filiere']],
                ['name' => 'id_niveau', 'label' => 'Niveau', 'type' => 'select', 'options' => 'niveaux', 'rules' => ['required', 'integer', 'exists:niveau,id_niveau']],
            ],
        ],
        'notifications' => [
            'title' => 'Notifications',
            'table' => 'notification',
            'key' => 'id_notif',
            'sort' => 'date',
            'search' => ['motif', 'description'],
            'fields' => [
                ['name' => 'motif', 'label' => 'Objet', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
                ['name' => 'description', 'label' => 'Message', 'type' => 'textarea', 'rules' => ['required', 'string']],
                ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'heure', 'label' => 'Heure', 'type' => 'time', 'rules' => ['required', 'date_format:H:i']],
                ['name' => 'id_eve', 'label' => 'Événement lié', 'type' => 'select', 'options' => 'evenements', 'rules' => ['required', 'integer', 'exists:evenement,id_eve']],
                ['name' => 'recipient_ids', 'label' => 'Destinataires', 'type' => 'multiselect', 'options' => 'utilisateurs', 'rules' => ['required', 'array', 'min:1']],
            ],
        ],
    ];

    public function index(Request $request, string $module)
    {
        $definition = $this->definition($module);
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
        ]);
        $query = DB::table($definition['table']);

        if (! empty($filters['search']) && $definition['search'] !== []) {
            $query->where(function (Builder $searchQuery) use ($definition, $filters) {
                foreach ($definition['search'] as $index => $column) {
                    $method = $index === 0 ? 'where' : 'orWhere';
                    $searchQuery->{$method}($column, 'like', '%'.$filters['search'].'%');
                }
            });
        }

        $records = $query->orderBy($definition['sort'])->paginate(15)->withQueryString();
        $options = $this->options($definition);
        $recipientsByRecord = [];

        if ($module === 'notifications') {
            $recipientRows = DB::table('notification_user')
                ->whereIn('id_notif', $records->pluck('id_notif'))
                ->get(['id_notif', 'id_user']);

            foreach ($recipientRows as $recipient) {
                $recipientsByRecord[$recipient->id_notif][] = (string) $recipient->id_user;
            }
        }

        return view('operations.index', compact(
            'definition',
            'filters',
            'module',
            'options',
            'records',
            'recipientsByRecord'
        ));
    }

    public function store(Request $request, string $module)
    {
        $definition = $this->definition($module);
        $data = $this->validatedData($request, $definition);
        $this->validateBusinessRules($module, $data);

        DB::transaction(function () use ($module, $definition, $data) {
            $recipients = $data['recipient_ids'] ?? [];
            unset($data['recipient_ids']);

            if ($module === 'annees' && $data['statut'] === 'actif') {
                DB::table('annee_academique')->update(['statut' => 'inactif']);
            }

            if ($definition['key'] === null || in_array($definition['key'], ['code_ue', 'code_ec'], true)) {
                DB::table($definition['table'])->insert($data);
                $id = null;
            } else {
                $id = DB::table($definition['table'])->insertGetId($data, $definition['key']);
            }

            if ($module === 'notifications') {
                $this->syncRecipients((int) $id, $recipients);
            }
        });

        return redirect()->route('operations.index', $module)->with('success', $definition['title'].' : enregistrement ajouté.');
    }

    public function update(Request $request, string $module, string $record)
    {
        $definition = $this->definition($module);
        $query = $this->recordQuery($module, $definition, $record);
        $existing = (array) $query->first();
        abort_if($existing === [], 404);

        $data = $this->validatedData($request, $definition, $record);
        $this->validateBusinessRules($module, $data, $record);

        DB::transaction(function () use ($module, $definition, $data, $record) {
            $recipients = $data['recipient_ids'] ?? [];
            unset($data['recipient_ids']);

            if ($module === 'annees' && $data['statut'] === 'actif') {
                DB::table('annee_academique')->where('id_annee', '<>', $record)->update(['statut' => 'inactif']);
            }

            $this->recordQuery($module, $definition, $record)->update($data);

            if ($module === 'notifications') {
                $this->syncRecipients((int) $record, $recipients);
            }
        });

        return redirect()->route('operations.index', $module)->with('success', $definition['title'].' : enregistrement modifié.');
    }

    public function destroy(string $module, string $record)
    {
        $definition = $this->definition($module);
        $query = $this->recordQuery($module, $definition, $record);
        abort_if(! $query->exists(), 404);

        if ($this->hasDependents($module, $record)) {
            return redirect()->route('operations.index', $module)
                ->with('error', 'Suppression refusée : cet élément est encore utilisé par des données liées.');
        }

        $query->delete();

        return redirect()->route('operations.index', $module)->with('success', $definition['title'].' : enregistrement supprimé.');
    }

    private function definition(string $module): array
    {
        abort_unless(isset(self::DEFINITIONS[$module]), 404);

        return self::DEFINITIONS[$module];
    }

    private function validatedData(Request $request, array $definition, ?string $record = null): array
    {
        $rules = [];

        foreach ($definition['fields'] as $field) {
            $rules[$field['name']] = $field['rules'];
        }

        if (isset($definition['key']) && in_array($definition['key'], ['code_ue', 'code_ec'], true)) {
            $table = $definition['table'];
            $key = $definition['key'];
            $rules[$key][] = $record === null
                ? 'unique:'.$table.','.$key
                : 'unique:'.$table.','.$key.','.$record.','.$key;
        }

        if ($record !== null && isset($definition['key'])) {
            $rules[$definition['key']] = ['sometimes'];
        }

        if ($record !== null && in_array($definition['key'], ['code_ue', 'code_ec'], true)) {
            unset($rules[$definition['key']]);
        }

        $validated = $request->validate($rules);

        if ($record !== null && isset($definition['key'])) {
            unset($validated[$definition['key']]);
        }

        return $validated;
    }

    private function validateBusinessRules(string $module, array $data, ?string $record = null): void
    {
        if ($module === 'annees' && $data['date_fin_annee_academique'] < $data['date_debut_annee_academique']) {
            $this->fail('date_fin_annee_academique', 'La date de fin doit être postérieure à la date de début.');
        }

        if ($module === 'semestres') {
            $query = DB::table('semestre')->where('id_annee', $data['id_annee'])->where('nbre_sem', $data['nbre_sem']);
            if ($record !== null) {
                $query->where('id_sem', '<>', $record);
            }
            if ($query->exists()) {
                $this->fail('nbre_sem', 'Ce semestre existe déjà pour cette année académique.');
            }
        }

        if ($module === 'ues' && $record === null && DB::table('ue')->where('code_ue', $data['code_ue'])->exists()) {
            $this->fail('code_ue', 'Ce code UE est déjà utilisé.');
        }

        if ($module === 'ecs') {
            if ((int) $data['nbre_heure'] !== (int) $data['heure_tcm'] + (int) $data['heure_td'] + (int) $data['heure_tp']) {
                $this->fail('nbre_heure', 'Le volume total doit correspondre à la somme des heures CM, TD et TP.');
            }

            if (DB::table('ue')->where('code_ue', $data['code_ue'])->value('code_filiere') !== $data['code_filiere']) {
                $this->fail('code_filiere', 'La filière doit être celle de l’UE sélectionnée.');
            }

            if ($record === null && DB::table('ec')->where('code_ec', $data['code_ec'])->exists()) {
                $this->fail('code_ec', 'Ce code EC est déjà utilisé.');
            }
        }

        if ($module === 'affectations') {
            $this->assertTeacher($data['id_user']);
            $hourColumn = ['CM' => 'heure_tcm', 'TD' => 'heure_td', 'TP' => 'heure_tp'][$data['type_cours']];
            $allowedHours = (int) DB::table('ec')->where('code_ec', $data['code_ec'])->value($hourColumn);
            $assignedHours = (int) DB::table('enseigner')
                ->where('code_ec', $data['code_ec'])
                ->where('type_cours', $data['type_cours'])
                ->when($record !== null, function (Builder $query) use ($record) {
                    [$idUser, $codeEc, $type] = $this->decodeCompositeKey($record);
                    $query->where(function (Builder $exclude) use ($idUser, $codeEc, $type) {
                        $exclude->where('id_user', '<>', $idUser)
                            ->orWhere('code_ec', '<>', $codeEc)
                            ->orWhere('type_cours', '<>', $type);
                    });
                })
                ->sum('vol_attribue');

            if ($assignedHours + $data['vol_attribue'] > $allowedHours) {
                $this->fail('vol_attribue', 'Le volume affecté dépasse le volume horaire prévu pour ce type de cours.');
            }

            $duplicate = DB::table('enseigner')
                ->where('id_user', $data['id_user'])
                ->where('code_ec', $data['code_ec'])
                ->where('type_cours', $data['type_cours']);
            if ($record !== null) {
                [$idUser, $codeEc, $type] = $this->decodeCompositeKey($record);
                $duplicate->where(function (Builder $query) use ($idUser, $codeEc, $type) {
                    $query->where('id_user', '<>', $idUser)
                        ->orWhere('code_ec', '<>', $codeEc)
                        ->orWhere('type_cours', '<>', $type);
                });
            }
            if ($duplicate->exists()) {
                $this->fail('id_user', 'Cette affectation existe déjà.');
            }
        }

        if ($module === 'tranches') {
            $start = Carbon::createFromFormat('H:i', $data['heure_debut']);
            $end = Carbon::createFromFormat('H:i', $data['heure_fin']);
            if ($end->lessThanOrEqualTo($start) || (int) $end->diffInMinutes($start) !== (int) $data['duree_tranche'] * 60) {
                $this->fail('duree_tranche', 'La durée doit correspondre à l’intervalle entre les heures de début et de fin.');
            }
        }

        if ($module === 'edt') {
            if ($data['date_fin'] < $data['date_debut']) {
                $this->fail('date_fin', 'La date de fin doit être postérieure à la date de début.');
            }
            $overlap = DB::table('edt')
                ->where('code_classe', $data['code_classe'])
                ->where('date_debut', '<=', $data['date_fin'])
                ->where('date_fin', '>=', $data['date_debut']);
            if ($record !== null) {
                $overlap->where('id_edt', '<>', $record);
            }
            if ($overlap->exists()) {
                $this->fail('code_classe', 'Un emploi du temps existe déjà sur cette période pour cette classe.');
            }
        }

        if ($module === 'seances') {
            $this->assertTeacher($data['id_user']);
            $edt = DB::table('edt')->where('id_edt', $data['id_edt'])->first();
            if ($data['date'] < $edt->date_debut || $data['date'] > $edt->date_fin) {
                $this->fail('date', 'La séance doit être comprise dans la période de l’emploi du temps.');
            }
            $classSize = (int) DB::table('classe')->where('code_classe', $edt->code_classe)->value('nb_etudiant');
            $roomCapacity = (int) DB::table('salle')->where('id_salle', $data['id_salle'])->value('nbre_place');
            if ($roomCapacity < $classSize) {
                $this->fail('id_salle', 'La salle ne peut pas accueillir l’effectif de la classe.');
            }
            if (! DB::table('enseigner')->where('id_user', $data['id_user'])->where('code_ec', $data['code_ec'])->exists()) {
                $this->fail('id_user', 'L’enseignant doit être affecté à cet EC avant de planifier une séance.');
            }

            $conflict = DB::table('seance')
                ->where('date', $data['date'])
                ->where('id_tranche', $data['id_tranche'])
                ->where(function (Builder $query) use ($data, $edt) {
                    $query->where('id_salle', $data['id_salle'])
                        ->orWhere('id_user', $data['id_user'])
                        ->orWhereIn('id_edt', function ($classSchedules) use ($edt) {
                            $classSchedules->select('id_edt')->from('edt')->where('code_classe', $edt->code_classe);
                        });
                });
            if ($record !== null) {
                $conflict->where('id_seance', '<>', $record);
            }
            if ($conflict->exists()) {
                $this->fail('id_tranche', 'La salle, l’enseignant ou la classe est déjà occupé sur cette tranche.');
            }
        }

        if ($module === 'evenements') {
            if ($data['date_fin'] < $data['date_debut']) {
                $this->fail('date_fin', 'La date de fin doit être postérieure à la date de début.');
            }
            if (! DB::table('filiere_niveau')->where('code_filiere', $data['code_filiere'])->where('id_niveau', $data['id_niveau'])->exists()) {
                $this->fail('id_niveau', 'Ce niveau n’est pas proposé dans la filière choisie.');
            }
        }

        if ($module === 'notifications') {
            $event = DB::table('evenement')->where('id_eve', $data['id_eve'])->first();
            if ($data['date'] < $event->date_debut || $data['date'] > $event->date_fin) {
                $this->fail('date', 'La notification doit être datée pendant la période de l’événement.');
            }
        }
    }

    private function options(array $definition): array
    {
        $options = [];

        foreach ($definition['fields'] as $field) {
            if (! isset($field['options'])) {
                continue;
            }

            $options[$field['name']] = match ($field['options']) {
                'annees' => DB::table('annee_academique')->orderByDesc('date_debut_annee_academique')->pluck('libelle_annee_academique', 'id_annee')->all(),
                'filieres' => DB::table('filiere')->orderBy('nom_filiere')->pluck('nom_filiere', 'code_filiere')->all(),
                'niveaux' => DB::table('niveau')->orderBy('libelle_niveau')->pluck('libelle_niveau', 'id_niveau')->all(),
                'ues' => DB::table('ue')->orderBy('code_ue')->pluck('libelle_ue', 'code_ue')->all(),
                'ecs' => DB::table('ec')->orderBy('code_ec')->pluck('libelle_ec', 'code_ec')->all(),
                'enseignants' => $this->teacherOptions(),
                'classes' => DB::table('classe')->orderBy('code_classe')->pluck('code_classe', 'code_classe')->all(),
                'edts' => DB::table('edt')->orderByDesc('date_debut')->get()->mapWithKeys(fn (object $edt) => [
                    $edt->id_edt => $edt->code_classe.' ('.$edt->date_debut.' – '.$edt->date_fin.')',
                ])->all(),
                'tranches' => DB::table('tranche')->orderBy('heure_debut')->get()->mapWithKeys(fn (object $tranche) => [
                    $tranche->id_tranche => $tranche->libelle_tranche.' ('.substr($tranche->heure_debut, 0, 5).'–'.substr($tranche->heure_fin, 0, 5).')',
                ])->all(),
                'salles' => DB::table('salle')->orderBy('libelle_salle')->get()->mapWithKeys(fn (object $salle) => [
                    $salle->id_salle => $salle->libelle_salle.' ('.$salle->nbre_place.' places)',
                ])->all(),
                'evenements' => DB::table('evenement')->orderByDesc('date_debut')->pluck('libelle_eve', 'id_eve')->all(),
                'utilisateurs' => DB::table('users')->orderBy('name_user')->get()->mapWithKeys(fn (object $user) => [
                    $user->id_user => trim($user->name_user.' '.$user->last_name_user).' ('.$user->email.')',
                ])->all(),
                'types_ue' => ['fondamentale' => 'Fondamentale', 'optionnelle' => 'Optionnelle', 'transversale' => 'Transversale'],
                'types_cours' => ['CM' => 'CM', 'TD' => 'TD', 'TP' => 'TP'],
                'statuts_annee' => ['actif' => 'Active', 'inactif' => 'Inactive'],
                'statuts_edt' => ['en attente' => 'En attente', 'actif' => 'Actif'],
                'statuts_seance' => ['en cours' => 'En cours', 'validÃ©' => 'Validé', 'facturÃ©' => 'Facturé'],
            };
        }

        return $options;
    }

    private function teacherOptions(): array
    {
        return DB::table('users')
            ->join('users_role', 'users_role.id_user', '=', 'users.id_user')
            ->join('role', 'role.id_role', '=', 'users_role.id_role')
            ->whereRaw('LOWER(role.libelle) LIKE ?', ['%enseignant%'])
            ->orderBy('users.name_user')
            ->select('users.id_user', 'users.name_user', 'users.last_name_user', 'users.email')
            ->get()
            ->unique('id_user')
            ->mapWithKeys(fn (object $user) => [
                $user->id_user => trim($user->name_user.' '.$user->last_name_user).' ('.$user->email.')',
            ])
            ->all();
    }

    private function recordQuery(string $module, array $definition, string $record): Builder
    {
        $query = DB::table($definition['table']);

        if ($module === 'affectations') {
            [$idUser, $codeEc, $type] = $this->decodeCompositeKey($record);

            return $query->where('id_user', $idUser)->where('code_ec', $codeEc)->where('type_cours', $type);
        }

        return $query->where($definition['key'], $record);
    }

    private function decodeCompositeKey(string $record): array
    {
        $parts = explode('~', $record);
        abort_unless(count($parts) === 3 && ctype_digit($parts[0]) && preg_match('/^[A-Za-z0-9_-]+$/', $parts[1]), 404);

        return [(int) $parts[0], $parts[1], $parts[2]];
    }

    private function hasDependents(string $module, string $record): bool
    {
        return match ($module) {
            'annees' => DB::table('semestre')->where('id_annee', $record)->exists()
                || DB::table('inscription')->where('id_annee', $record)->exists(),
            'ues' => DB::table('ec')->where('code_ue', $record)->exists(),
            'ecs' => DB::table('enseigner')->where('code_ec', $record)->exists()
                || DB::table('seance')->where('code_ec', $record)->exists(),
            'tranches' => DB::table('seance')->where('id_tranche', $record)->exists(),
            'salles' => DB::table('seance')->where('id_salle', $record)->exists(),
            'edt' => DB::table('seance')->where('id_edt', $record)->exists(),
            'evenements' => DB::table('notification')->where('id_eve', $record)->exists(),
            default => false,
        };
    }

    private function syncRecipients(int $notificationId, array $recipientIds): void
    {
        DB::table('notification_user')->where('id_notif', $notificationId)->delete();
        $timestamp = now();
        $rows = array_map(fn (string|int $userId) => [
            'id_notif' => $notificationId,
            'id_user' => (int) $userId,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ], $recipientIds);

        if ($rows !== []) {
            DB::table('notification_user')->insert($rows);
        }
    }

    private function assertTeacher(int $userId): void
    {
        $isTeacher = DB::table('users_role')
            ->join('role', 'role.id_role', '=', 'users_role.id_role')
            ->where('users_role.id_user', $userId)
            ->whereRaw('LOWER(role.libelle) LIKE ?', ['%enseignant%'])
            ->exists();

        if (! $isTeacher) {
            $this->fail('id_user', 'Sélectionnez un utilisateur ayant le rôle Enseignant.');
        }
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
