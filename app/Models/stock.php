<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Stock
 *
 * @property $id
 * @property $producto_id
 * @property $cantidad
 * @property $created_at
 * @property $updated_at
 *
 * @property Producto $producto
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Stock extends Model
{
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['producto_id', 'cantidad'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'cantidad' => 'integer'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function producto()
    {
        return $this->belongsTo(\App\Models\Producto::class, 'producto_id', 'id');
    }

    /**
     * Disminuir stock
     */
    public function disminuir($cantidad)
    {
        if ($this->cantidad >= $cantidad) {
            $this->cantidad -= $cantidad;
            return $this->save();
        }
        return false;
    }

    /**
     * Aumentar stock
     */
    public function aumentar($cantidad)
    {
        $this->cantidad += $cantidad;
        return $this->save();
    }

    /**
     * Verificar si hay stock suficiente
     */
    public function hayStockSuficiente($cantidadRequerida)
    {
        return $this->cantidad >= $cantidadRequerida;
    }

    /**
     * Scope para productos con stock bajo
     */
    public function scopeStockBajo($query, $minimo = 10)
    {
        return $query->where('cantidad', '<=', $minimo);
    }
}
