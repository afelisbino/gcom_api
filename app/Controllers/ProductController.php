<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\FornecedorModel;
use App\Models\ProdutoModel;
use App\Models\ProdutoV1Model;
use CodeIgniter\RESTful\ResourceController;
use phpDocumentor\Reflection\Types\Integer;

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

        helper('functions_helpers');
    }

    public function importProduct(int $emp_id = 0){

        $produtosSite = $this->produtosV1->getProducts();

        if(!empty($produtosSite)){
            var_dump("Produtos encontrado");

            foreach($produtosSite as $product){
                var_dump($product);

                $insert['pro_codigo'] = $product['pro_codigo'];
                $insert['pro_nome'] = ucfirst($product['pro_nome']);
                $insert['pro_descricao'] = null;
                $insert['pro_valor_venda'] = $product['pro_valor_venda'];
                $insert['pro_disponivel'] = "1";
                $insert['pro_foto'] = "uploads/product.png";
                $insert['emp_id'] = $emp_id;
                $insert['est_qtd_atual'] = (Integer) (isset($product['est_qtd_atual']) && !empty($product['est_qtd_atual'])) ? $product['est_qtd_atual'] : 0;
                $insert['est_qtd_minimo'] = (Integer) (isset($product['est_qtd_minimo']) && !empty($product['est_qtd_minimo'])) ? $product['est_qtd_minimo'] : 0;

                $forn = $this->fornecedor->where(['frn_nome' => $product['frn_nome'], 'emp_id' => $emp_id])->first();
                
                $insert['frn_id'] = (Integer) $forn['frn_id'];

                $cat = $this->categoria->where(['cat_nome' => $product['cat_nome'], 'emp_id' => $emp_id])->first();
                
                $insert['cat_id'] = (Integer) (!empty($cat['cat_id']) || isset($cat['cat_id'])) ? $cat['cat_id'] : 71;

                var_dump($this->produtos->saveProduct($insert));
            }
        }
        else{
            var_dump("Produtos não encontrado");
        }
    }
}