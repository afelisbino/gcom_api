<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\FornecedorModel;
use App\Models\ProdutoModel;
use App\Models\ProdutoV1Model;
use CodeIgniter\RESTful\ResourceController;

class ProductController extends ResourceController{

    private $produtosV1;
    private $produtos;
    private $fornecedor;
    private $categoria;

    public function __construct()
    {
        $this->produtosV1 = new ProdutoV1Model();
        $this->produtos = new ProdutoModel();
        $this->fornecedor = new FornecedorModel();
        $this->categoria = new CategoriaModel();
    }

    public function importProduct(int $emp_id = 0){

        $produtosSite = $this->produtosV1->getProducts();

        if(!empty($produtosSite)){
            foreach($produtosSite as $product){
                $insert['pro_codigo'] = null;
                $insert['pro_nome'] = $product->pro_nome;
                $insert['pro_descricao'] = $product->pro_descricao;
                $insert['pro_valor_venda'] = 1.00;
                $insert['pro_disponivel'] = 0;
                $insert['pro_foto'] = "app/Assets/uploads/" . $product->pro_foto;
                $insert['emp_id'] = $emp_id;
                $insert['est_qtd_atual'] = 0;
                $insert['est_qtd_minimo'] = 0;

                $forn = $this->fornecedor->where(['frn_nome' => $product->pro_fabricante, 'emp_id' => $emp_id])->find();
                
                $insert['frn_id'] = $forn[0]['frn_id'];

                $cat = $this->categoria->where(['cat_nome' => $product->cat_nome, 'emp_id' => $emp_id])->find();
                
                $insert['cat_id'] = $cat[0]['cat_id'];

                $this->produtos->saveProduct($insert);
            }
        }
    }
}