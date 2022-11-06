<?php

namespace App\Models;

use CodeIgniter\Model;

class SaidaProdutoPedidoModel extends Model
{
    protected $table      = 'pedido_has_saida_produto';
    protected $returnType = 'array';
    protected $allowedFields = [
        'ped_id',
        'spr_id'
    ];

}
