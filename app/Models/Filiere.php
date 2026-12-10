<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Filiere
 *
 * @property int $idFiliere
 * @property string $nomFiliere
 * @property string|null $filiere_description
 * @property string|null $filiere_duree
 * @property string $code_filiere
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Collection|Departement[] $departements
 * @property Collection|Niveau[] $niveaux
 * @property Collection|ModuleUe[] $module_ues
 */
class Filiere extends Model
{
    protected $table = 'filiere';

    protected $primaryKey = 'code_filiere';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'code_filiere',
        'nom_filiere',
        'description_filiere',
        'duree_filiere',
        'id_departement',
    ];

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'id_departement', 'id_departement');
    }

    public function departements()
    {
        return $this->hasMany(Departement::class, 'idFiliere');
    }

    public function niveaux()
    {
        return $this->belongsToMany(Niveau::class, 'filiere_niveau', 'code_filiere', 'id_niveau');
    }

    public function ues()
    {
        return $this->hasMany(Ue::class, 'code_filiere', 'code_filiere');
    }

    public function evenements()
    {
        return $this->hasMany(Evenement::class, 'code_filiere', 'code_filiere');
    }

    public function module_ues()
    {
        return $this->hasMany(ModuleUe::class, 'idFiliere');
    }
}
