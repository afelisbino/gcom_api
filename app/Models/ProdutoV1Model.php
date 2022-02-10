<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoV1Model extends Model
{
    protected $DBGroup = null;
    protected $table      = 'produto';
    protected $primaryKey = 'pro_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'pro_codigo', 
        'pro_nome', 
        'pro_valor_venda',
        'cat_id', 
        'frn_id'
    ];

    public function __construct($banco = 'gcomv1')
    {
        $this->DBGroup = $banco;
    }

    public function getProducts(){
        $this->join('categoria', 'categoria.cat_id = produto.cat_id', 'left');
        $this->join('fornecedor', 'fornecedor.frn_id = produto.frn_id', 'left');
        $this->join('estoque', 'estoque.pro_id = produto.pro_id', 'left');

        return $this->get()->getResultArray();
    }
}