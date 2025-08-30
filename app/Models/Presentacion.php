<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Presentacion extends Model
{
    use HasFactory;

    protected $table = 'presentaciones';

    public function productos()
    {
        return $this->belongsToMany(Producto::class);
    }

    public function caracteristica()
    {
        return $this->belongsTo(Caracteristica::class);
    }

    protected $fillable = ['caracteristica_id'];
}
