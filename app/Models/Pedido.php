<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = ['cliente_id','total','fecha','estatus'];

    //un pedido pertenece a un cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
    //un pedido tiene mucho productos
    public function Producto()
    {
        return $this->hasMany(Producto::class);
    }
         public function pedidodetalles()
    {
        return $this->hasMany(PedidoDetalle::class, 'pedido_id');
    }
}
