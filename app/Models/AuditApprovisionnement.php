<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditApprovisionnement extends Model
{
    use HasFactory;

    protected $fillable = [
        'approvisionnement_id',
        'type_action',
        'date_action',
        'nom_fournisseur',
        'design_produit',
        'qteentree_ancien',
        'qteentree_nouv',
        'user_id',
    ];

    // Relation avec l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}