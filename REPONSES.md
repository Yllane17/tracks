T1 : 201 

{
  "message": "Salle créée avec succès.",
  "data": {
    "libelle_salle": "Amphi 300",
    "nbre_place": 300,
    "batiment": "Bâtiment A",
    "updated_at": "2026-11-25T21:51:04.000000Z",
    "created_at": "2026-11-25T21:51:04.000000Z",
    "id_salle": 1
  }
}

T2:  200

{
  "total": 1,
  "data": [
    {
      "id_salle": 1,
      "libelle_salle": "Amphi 300",
      "nbre_place": 300,
      "batiment": "Bâtiment A",
      "created_at": "2026-11-25T21:51:04.000000Z",
      "updated_at": "2026-11-25T21:51:04.000000Z"
    }
  ]
}

T3: 200

{
  "data": {
    "id_salle": 1,
    "libelle_salle": "Amphi 300",
    "nbre_place": 300,
    "batiment": "Bâtiment A",
    "created_at": "2026-11-25T21:51:04.000000Z",
    "updated_at": "2026-11-25T21:51:04.000000Z"
  }
}

T4 : 404

{
  "message": "No query results for model [App\\Models\\Salle] 9999",
  "exception": "Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException",
  "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Exceptions\\Handler.php",
  "line": 679,
  "trace": [
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Exceptions\\Handler.php",
      "line": 627,
      "function": "prepareException",
      "class": "Illuminate\\Foundation\\Exceptions\\Handler",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Pipeline.php",
      "line": 51,
      "function": "render",
      "class": "Illuminate\\Foundation\\Exceptions\\Handler",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 224,
      "function": "handleException",
      "class": "Illuminate\\Routing\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 137,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Router.php",
      "line": 821,
      "function": "then",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Router.php",
      "line": 800,
      "function": "runRouteWithinStack",
      "class": "Illuminate\\Routing\\Router",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Router.php",
      "line": 764,
      "function": "runRoute",
      "class": "Illuminate\\Routing\\Router",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Router.php",
      "line": 753,
      "function": "dispatchToRoute",
      "class": "Illuminate\\Routing\\Router",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Kernel.php",
      "line": 200,
      "function": "dispatch",
      "class": "Illuminate\\Routing\\Router",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 180,
      "function": "{closure:Illuminate\\Foundation\\Http\\Kernel::dispatchToRouter():197}",
      "class": "Illuminate\\Foundation\\Http\\Kernel",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\mcp\\src\\Server\\Middleware\\AddAuthorizationFramingHeaders.php",
      "line": 18,
      "function": "{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 219,
      "function": "handle",
      "class": "Laravel\\Mcp\\Server\\Middleware\\AddAuthorizationFramingHeaders",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\mcp\\src\\Server\\Middleware\\AddWwwAuthenticateHeader.php",
      "line": 28,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 219,
      "function": "handle",
      "class": "Laravel\\Mcp\\Server\\Middleware\\AddWwwAuthenticateHeader",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest.php",
      "line": 38,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Middleware\\ConvertEmptyStringsToNull.php",
      "line": 31,
      "function": "handle",
      "class": "Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 219,
      "function": "handle",
      "class": "Illuminate\\Foundation\\Http\\Middleware\\ConvertEmptyStringsToNull",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest.php",
      "line": 38,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Middleware\\TrimStrings.php",
      "line": 51,
      "function": "handle",
      "class": "Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 219,
      "function": "handle",
      "class": "Illuminate\\Foundation\\Http\\Middleware\\TrimStrings",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Http\\Middleware\\ValidatePostSize.php",
      "line": 27,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 219,
      "function": "handle",
      "class": "Illuminate\\Http\\Middleware\\ValidatePostSize",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Middleware\\PreventRequestsDuringMaintenance.php",
      "line": 109,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 219,
      "function": "handle",
      "class": "Illuminate\\Foundation\\Http\\Middleware\\PreventRequestsDuringMaintenance",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Http\\Middleware\\HandleCors.php",
      "line": 74,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 219,
      "function": "handle",
      "class": "Illuminate\\Http\\Middleware\\HandleCors",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Http\\Middleware\\TrustProxies.php",
      "line": 58,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 219,
      "function": "handle",
      "class": "Illuminate\\Http\\Middleware\\TrustProxies",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Middleware\\InvokeDeferredCallbacks.php",
      "line": 22,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 219,
      "function": "handle",
      "class": "Illuminate\\Foundation\\Http\\Middleware\\InvokeDeferredCallbacks",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Http\\Middleware\\ValidatePathEncoding.php",
      "line": 26,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 219,
      "function": "handle",
      "class": "Illuminate\\Http\\Middleware\\ValidatePathEncoding",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php",
      "line": 137,
      "function": "{closure:{closure:Illuminate\\Pipeline\\Pipeline::carry():194}:195}",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Kernel.php",
      "line": 175,
      "function": "then",
      "class": "Illuminate\\Pipeline\\Pipeline",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Kernel.php",
      "line": 144,
      "function": "sendRequestThroughRouter",
      "class": "Illuminate\\Foundation\\Http\\Kernel",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php",
      "line": 1220,
      "function": "handle",
      "class": "Illuminate\\Foundation\\Http\\Kernel",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\public\\index.php",
      "line": 20,
      "function": "handleRequest",
      "class": "Illuminate\\Foundation\\Application",
      "type": "->"
    },
    {
      "file": "D:\\COURS\\DEVELOPPEMENT D'API REST LARAVEL\\TP\\tracks\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\resources\\server.php",
      "line": 23,
      "function": "require_once"
    }
  ]
}

T5: 422 

{
  "message": "The libelle salle field is required. (and 1 more error)",
  "errors": {
    "libelle_salle": [
      "The libelle salle field is required."
    ],
    "batiment": [
      "The batiment field is required."
    ]
  }
}

T6: 200

{
  "message": "Salle modifiée avec succès.",
  "data": {
    "id_salle": 1,
    "libelle_salle": "Amphi 300",
    "nbre_place": 300,
    "batiment": "Bâtiment A",
    "created_at": "2026-11-25T21:51:04.000000Z",
    "updated_at": "2026-11-25T21:51:04.000000Z"
  }
}

T7 : 422

{
  "message": "The libelle salle field is required. (and 1 more error)",
  "errors": {
    "libelle_salle": [
      "The libelle salle field is required."
    ],
    "batiment": [
      "The batiment field is required."
    ]
  }
}

T8 : 204 puis 404

La salle 2 est supprimée avec 204 No Content puis `GET /api/salles/2` retourne 404.

## Réflexions

**Réflexion 1.** Le groupe `web` utilise les sessions et la protection CSRF, tandis que le groupe `api` utilise les middlewares API et ne demande pas de jeton CSRF sur les routes POST.

**Réflexion 2.** Une API n'affiche pas de formulaires HTML : `create()` et `edit()` sont inutiles. Elle reçoit les données directement dans `store()` et `update()`.

**Réflexion 3.** `PUT` remplace la ressource et exige les champs requis ; `PATCH` autorise une modification partielle grâce à `sometimes`. Dans `SalleApiController::update()`, `$request->isMethod('patch')` active cette différence.

**Réflexion 4.** `409` indique un conflit métier : la salle possède des séances. Sans vérification, `onDelete('cascade')` supprimerait automatiquement les séances liées. Ce serait une perte de données silencieuse ; `400` désignerait une requête invalide et `500` une erreur serveur.

**Réflexion 5.** L'unicité globale du libellé n'est pas réaliste si plusieurs bâtiments peuvent porter la même dénomination. J'ai utilisé une règle unique sur le couple libellé/bâtiment dans le contrôleur des salles.

**Réflexion 6.** Laravel déduit le paramètre singulier à partir du nom de la ressource. Pour `niveaux`, `->parameters(['niveaux' => 'niveau'])` impose explicitement `{niveau}` et évite les ambiguïtés dans une application en français.

**Réflexion 7.** La version API conserve les règles métier de refus de suppression mais change la réponse : redirection Blade contre JSON avec codes HTTP. La règle « ne pas supprimer les données liées » doit vivre dans une couche métier partagée plutôt que dans les vues.

**Réflexion 8.** `Filiere` utilise `code_filiere` comme clé primaire, `$incrementing = false` et `$keyType = 'string'`, ce qui permet à `/api/filieres/GI` de fonctionner. Un `code_filiere` différent envoyé en modification est refusé par `422`, car la clé d'identité ne doit pas être modifiée silencieusement.

**Réflexion 9.** `attach()` ajoute sans retirer les anciens liens, `syncWithoutDetaching()` ajoute tout en conservant les anciens liens, alors que `sync()` remplace exactement la liste. `sync()` est donc l'opération idempotente adaptée à un `PUT`.

**Réflexion 10.** `roles` est retiré des données envoyées à `User::create()` avant la création de l'utilisateur, puis synchronisé séparément. `$fillable` limite l'assignation de masse et réduit les champs inattendus envoyés par un client.

**Réflexion 11.** `$hidden = ['password', 'remember_token']` empêche ces données sensibles d'apparaître dans une future réponse JSON. Cette protection est plus importante pour une API que pour une vue Blade, où les champs ne sont pas normalement rendus.
