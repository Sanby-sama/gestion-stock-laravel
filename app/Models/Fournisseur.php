<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $fillable = ['nom'];

    public function approvisionnements()
    {
        return $this->hasMany(Approvisionnement::class);
    }
}
