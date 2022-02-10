<?php

namespace App\Models;

use CodeIgniter\Model;

class SaidaProdutoModel extends Model
{
    protected $table      = 'saida_produto';
    protected $primaryKey = 'spr_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'spr_qtd',
        'spr_sub_total',
        'pro_id'
    ];

    public function getItemSale($rgv_id){
        $this->join('produto', 'produto.pro_id = saida_produto.pro_id', 'left');
        $this->join('registro_venda_has_saida_produto', 'registro_venda_has_saida_produto.spr_id = saida_produto.spr_id', 'inner');
        $this->where(['registro_venda_has_saida_produto.rgv_id' => $rgv_id]);
        $this->orderBy('saida_produto.spr_id', 'DESC');
        
        return $this->get()->getResultArray();
    }

    public function getTotal($rgv_id) {

        $this->selectSum('spr_sub_total', "total");
        $this->join('registro_venda_has_saida_produto', 'registro_venda_has_saida_produto.spr_id = saida_produto.spr_id', 'inner');
        $this->where(['registro_venda_has_saida_produto.rgv_id' => $rgv_id]);

        return $this->get()->getRow();
    }

    public function getQtdProduto($rgv_id, $pro_id){

        $this->selectSum('spr_qtd', 'spr_qtd_retirado');
        $this->join('registro_venda_has_saida_produto', 'registro_venda_has_saida_produto.spr_id = saida_produto.spr_id', 'inner');
        $this->where('registro_venda_has_saida_produto.rgv_id', $rgv_id);
        $this->where('saida_produto.pro_id', $pro_id);

        return $this->get()->getRow();
    }
}