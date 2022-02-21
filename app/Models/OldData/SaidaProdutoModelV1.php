<?php

namespace App\Models\OldData;

use CodeIgniter\Model;

class SaidaProdutoModelV1 extends Model
{
    protected $DBgroup;
    protected $table      = 'saida_produto';
    protected $primaryKey = 'spr_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'spr_qtd',
        'spr_sub_total',
        'pro_id',
        'rgv_id'
    ];

    public function __construct($banco = 'gcomv1')
    {
        $this->DBGroup = $banco;
    }

    public function getItens($rgv_id){

        $this->join('produto', 'produto.pro_id = saida_produto.pro_id', 'left');

        $this->where('rgv_id', $rgv_id);

        return $this->get()->getResultArray();
    }
}
