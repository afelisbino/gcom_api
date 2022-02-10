<?php

namespace App\Models;

use CodeIgniter\Model;

class SaidaProdutoVendaModel extends Model
{
    protected $table      = 'registro_venda_has_saida_produto';
    protected $returnType = 'array';
    protected $allowedFields = [
        'rgv_id',
        'spr_id'
    ];

    public function removerItemVenda($spr_id){
        $this->where('spr_id', $spr_id);
        
        return $this->delete();
    }
}