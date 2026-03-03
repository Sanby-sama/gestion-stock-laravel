<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = ['design', 'stock'];

    public function approvisionnements()
    {
        return $this->hasMany(Approvisionnement::class);
    }
}
