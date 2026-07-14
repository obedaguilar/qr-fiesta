<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invitado extends Model
{
    protected $fillable = [
        'fiesta_id',
        'nombre',
        'telefono',
        'correo',
        'asistira'
    ];


    public function fiesta(): BelongsTo
    {
        return $this->belongsTo(Fiesta::class);
    }
}