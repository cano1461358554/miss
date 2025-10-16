<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Tipomovimiento
 *
 * @property $id
 * @property $nombre_movimiento
 * @property $created_at
 * @property $updated_at
 *
 * @property Movimientoinventario[] $movimientoinventarios
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Tipomovimiento extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['nombre_movimiento'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function movimientoinventarios()
    {
        return $this->hasMany(\App\Models\Movimientoinventario::class, 'id', 'tipomovimiento_id');
    }
    
}
