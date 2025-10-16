<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Movimientoinventario
 *
 * @property $id
 * @property $producto_id
 * @property $cantidad_cambio
 * @property $fecha_movimiento
 * @property $tipomovimiento_id
 * @property $venta_id
 * @property $descripcion
 * @property $created_at
 * @property $updated_at
 *
 * @property Producto $producto
 * @property Tipomovimiento $tipomovimiento
 * @property Venta $venta
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Movimientoinventario extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['producto_id', 'cantidad_cambio', 'fecha_movimiento', 'tipomovimiento_id', 'venta_id', 'descripcion'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function producto()
    {
        return $this->belongsTo(\App\Models\Producto::class, 'producto_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tipomovimiento()
    {
        return $this->belongsTo(\App\Models\Tipomovimiento::class, 'tipomovimiento_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function venta()
    {
        return $this->belongsTo(\App\Models\Venta::class, 'venta_id', 'id');
    }
    
}
