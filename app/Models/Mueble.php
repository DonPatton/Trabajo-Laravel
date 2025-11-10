<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mueble extends Model
{
    protected $fillable = ['nombre', 'tipo', 'material', 'precio', 'stock'];

    public function ventas()
    {
        return $this->belongsToMany(Venta::class, 'mueble_venta') //conexion muchos a mucho entre Model y Venta, nesecita pivote mueble_venta
                    ->withPivot('cantidad', 'precio_unitario')
                    ->withTimestamps();
    }
}
