<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('all navbar management pages are reachable', function () {
    foreach ([
        'annees',
        'semestres',
        'ues',
        'affectations',
        'ecs',
        'tranches',
        'salles',
        'edt',
        'seances',
        'evenements',
        'notifications',
    ] as $module) {
        $this->get(route('operations.index', $module))->assertOk();
    }
});

test('only one academic year can be active', function () {
    $firstYear = [
        'libelle_annee_academique' => '2025-2026',
        'date_debut_annee_academique' => '2025-09-01',
        'date_fin_annee_academique' => '2026-07-31',
        'statut' => 'actif',
    ];
    $secondYear = [
        'libelle_annee_academique' => '2026-2027',
        'date_debut_annee_academique' => '2026-09-01',
        'date_fin_annee_academique' => '2027-07-31',
        'statut' => 'actif',
    ];

    $this->post(route('operations.store', 'annees'), $firstYear)->assertRedirect();
    $this->post(route('operations.store', 'annees'), $secondYear)->assertRedirect();

    expect(DB::table('annee_academique')->where('statut', 'actif')->count())->toBe(1)
        ->and(DB::table('annee_academique')->where('libelle_annee_academique', '2025-2026')->value('statut'))->toBe('inactif')
        ->and(DB::table('annee_academique')->where('libelle_annee_academique', '2026-2027')->value('statut'))->toBe('actif');
});

test('academic year dates are validated before saving', function () {
    $this->from(route('operations.index', 'annees'))
        ->post(route('operations.store', 'annees'), [
            'libelle_annee_academique' => '2026-2027',
            'date_debut_annee_academique' => '2027-09-01',
            'date_fin_annee_academique' => '2026-07-31',
            'statut' => 'inactif',
        ])
        ->assertRedirect(route('operations.index', 'annees'))
        ->assertSessionHasErrors('date_fin_annee_academique');

    expect(DB::table('annee_academique')->count())->toBe(0);
});
