<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
   use HasFactory;

   protected $fillable = [
      'codigo',
      'nombre',
      'descripcion',
      'fecha_vencimiento',
      'img_path',
      'marca_id',
      'presentacion_id',
   ];

   public function compras()
   {
      return $this->belongsToMany(Compra::class)->withTimestamps()
         ->wherePivot('cantidad', 'precio_compra', 'precio_venta');
   }

   public function ventas()
   {
      return $this->belongsToMany(Venta::class, 'producto_venta', 'producto_id', 'venta_id')
         ->withPivot('cantidad', 'precio_venta', 'descuento')
         ->withTimestamps();
   }

   public function categorias()
   {
      return $this->belongsToMany(Categoria::class)->withTimestamps();
   }

   public function marca()
   {
      return $this->belongsTo(Marca::class);
   }

   public function presentacion()
   {
      return $this->belongsTo(Presentacion::class);
   }


   public function handleUploadImage($image)
   {
      if (!$image) return null;

      $name = time() . '_' . $image->getClientOriginalName();

      // Guardar directamente en public/img/productos
      $image->move(public_path('img/productos'), $name);

      return $name;
   }
}
