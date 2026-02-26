<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    use HasFactory;

    protected $fillable = [
        'identificacion',
        'nombre',
        'email',
        'telefono',
        'direccion',
        'notas',
        'entidad_id',
        'fecha_nacimiento',
        'creado_por',
    ];

    /**
     * Obtener la entidad a la que pertenece el contacto.
     */
    public function entidad()
    {
        return $this->belongsTo(Entidad::class);
    }
}
