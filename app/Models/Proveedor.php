<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $fillable = [
        'persona_id',
        'razon_social',
        'direccion',
        'tipo_persona',
        'documento_id',
        'numero_documento'
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function compras()
    {
        return $this->hasMany(Compra::class);
    }
}
