<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Venta
 *
 * @property $id
 * @property $user_id
 * @property $fecha_venta
 * @property $total
 * @property $created_at
 * @property $updated_at
 *
 * @property User $user
 * @property Detalleventa[] $detalleventas
 * @property Movimientoinventario[] $movimientoinventarios
 * @property Asignaventa[] $asignaventas
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Venta extends Model
{
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['user_id', 'fecha_venta', 'total'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fecha_venta' => 'datetime',
        'total' => 'decimal:2'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function detalleventas()
    {
        return $this->hasMany(\App\Models\Detalleventa::class, 'venta_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function movimientoinventarios()
    {
        return $this->hasMany(\App\Models\Movimientoinventario::class, 'venta_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function asignaventas()
    {
        return $this->hasMany(\App\Models\Asignaventa::class, 'venta_id', 'id');
    }

    /**
     * Relación con Productos a través de DetalleVenta
     */
    public function productos()
    {
        return $this->belongsToMany(\App\Models\Producto::class, 'detalleventas', 'venta_id', 'producto_id')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal')
            ->withTimestamps();
    }

    /**
     * Calcular el total de la venta basado en los detalles
     */
    public function calcularTotal()
    {
        return $this->detalleventas->sum('subtotal');
    }

    /**
     * Scope para ventas de hoy
     */
    public function scopeHoy($query)
    {
        return $query->whereDate('fecha_venta', today());
    }

    /**
     * Scope para ventas de un usuario específico
     */
    public function scopePorUsuario($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
