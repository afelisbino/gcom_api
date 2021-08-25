<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoV1Model extends Model
{
    protected $DBGroup = 'frutavoV1';
    protected $table      = 'produtos';
    protected $primaryKey = 'pro_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'pro_nome',
        'pro_foto',
        'pro_descricao',
        'cat_id', 
        'pro_fabricante',
    ];

    public function getProducts(){
        $this->join('categoria', 'categoria.cat_id = produtos.cat_id', 'left');
        return $this->get()->getResult();
    }
}