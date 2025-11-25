<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    use HasFactory;

    // Campos permitidos para asignación masiva
    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'direccion',
        'notas',
        'entidad_id',
        'fecha_nacimiento',
        'creado_por',
    ];

    // Relación: Un contacto pertenece a una entidad
    public function entidad()
    {
        return $this->belongsTo(Entidad::class);
    }
}
