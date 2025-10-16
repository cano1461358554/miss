<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Detalleventa
 *
 * @property $id
 * @property $venta_id
 * @property $producto_id
 * @property $cantidad
 * @property $precio_unitario
 * @property $subtotal
 * @property $created_at
 * @property $updated_at
 *
 * @property Producto $producto
 * @property Venta $venta
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Detalleventa extends Model
{
    protected $table = 'detalleventas';

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['venta_id', 'producto_id', 'cantidad', 'precio_unitario', 'subtotal'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'cantidad' => 'integer',
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2'
    ];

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
    public function venta()
    {
        return $this->belongsTo(\App\Models\Venta::class, 'venta_id', 'id');
    }

    /**
     * Calcular el subtotal automáticamente
     */
    public function calcularSubtotal()
    {
        return $this->cantidad * $this->precio_unitario;
    }

    /**
     * Boot method para calcular subtotal antes de guardar
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($detalle) {
            if ($detalle->isDirty(['cantidad', 'precio_unitario'])) {
                $detalle->subtotal = $detalle->calcularSubtotal();
            }
        });
    }
}
