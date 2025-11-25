<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Contacto;

class Entidad extends Model
{
    use HasFactory;

    protected $table = 'entidades';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function contactos()
    {
        return $this->hasMany(Contacto::class);
    }
}
