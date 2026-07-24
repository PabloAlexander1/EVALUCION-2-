<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'duracion_estimada',
        'estado',
        'user_id',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
    ];

    /**
     * El servicio pertenece al usuario que lo registró.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
