<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    //use HasFactory;
    
    protected $fillable = ['cliente', 'total', 'fecha_venta'];

    public function muebles()
    {
        return $this->belongsToMany(Mueble::class, 'mueble_venta') //conexion muchos a mucho entre Venta y Model, nesecita pivote mueble_venta
                    ->withPivot('cantidad', 'precio_unitario')
                    ->withTimestamps();
    }
}
