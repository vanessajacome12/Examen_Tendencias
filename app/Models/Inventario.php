<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventario extends Model
{
    use HasFactory;

    protected $table = 'inventarios';

    public $timestamps = false;

    protected $fillable = [
        'producto_id',
        'tipo_movimiento',
        'cantidad',
        'descripcion',
        'fecha',
    ];

    public function producto()
{
    return $this->belongsTo(Producto::class);
}
}
