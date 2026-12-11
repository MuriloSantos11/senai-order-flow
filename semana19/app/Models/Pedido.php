<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Pedido extends Model
{
    protected $fillable = [
        'numero_pedido',
        'valor_total',
        'status',
    ];
}
