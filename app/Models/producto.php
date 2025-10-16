<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Producto
 *
 * @property $id
 * @property $descripcion
 * @property $precio_compra
 * @property $margen
 * @property $empresa_id
 * @property $created_at
 * @property $updated_at
 *
 * @property Empresa $empresa
 * @property Barra[] $barras
 * @property Detalleventa[] $detalleventas
 * @property Movimientoinventario[] $movimientoinventarios
 * @property Stock $stock
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Producto extends Model
{
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['descripcion', 'precio_compra', 'margen', 'empresa_id'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function empresa()
    {
        return $this->belongsTo(\App\Models\Empresa::class, 'empresa_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function barras()
    {
        return $this->hasMany(\App\Models\Barra::class, 'producto_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function detalleventas()
    {
        return $this->hasMany(\App\Models\Detalleventa::class, 'producto_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function movimientoinventarios()
    {
        return $this->hasMany(\App\Models\Movimientoinventario::class, 'producto_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function stock()
    {
        return $this->hasOne(\App\Models\Stock::class, 'producto_id', 'id');
    }

    /**
     * Accesor para calcular el precio de venta
     */
    public function getPrecioVentaAttribute()
    {
        return $this->precio_compra * (1 + $this->margen / 100);
    }

    /**
     * Scope para buscar productos
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('descripcion', 'LIKE', "%{$search}%")
            ->orWhere('id', $search);
    }
}
