<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditApprovisionnement extends Model
{
    // ⚠️ Important : Laravel va chercher la table au pluriel
    protected $table = 'audit_approvisionnements';

    // ⚠️ On désactive les timestamps car on n'a pas created_at / updated_at
    public $timestamps = false;

    protected $fillable = [
        'type_action',
        'date_action',
        'nom_fournisseur',
        'design_produit',
        'qteentree_ancien',
        'qteentree_nouv',
        'utilisateur'
    ];
}
