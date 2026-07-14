<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fiesta extends Model
{
    protected $fillable = [
        'nombre',
        'fecha',
        'direccion'
    ];


    public function invitados(): HasMany
    {
        return $this->hasMany(Invitado::class);
    }
}