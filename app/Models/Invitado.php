<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invitado extends Model
{
    protected $fillable = [
        'nombre',
        'telefono',
        'correo',
        'asistira',
        'fiesta_id'
    ];


    public function fiesta(): BelongsTo
    {
        return $this->belongsTo(Fiesta::class);
    }
}