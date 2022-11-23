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

    public function getItensPedido($ped_id)
    {
        $this->join('saida_produto', 'pedido_has_saida_produto.spr_id = saida_produto.spr_id', "inner");
        $this->join('produto', 'produto.pro_id = saida_produto.pro_id');
        $this->join('categoria', 'categoria.cat_id = produto.cat_id');
        $this->where('pedido_has_saida_produto.ped_id', $ped_id);

        return $this->get()->getResultArray();
    }
}
