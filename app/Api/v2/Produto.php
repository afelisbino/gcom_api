<?php

namespace App\Api\v2;

use App\Models\CategoriaModel;
use App\Models\EmpresaModel;
use App\Models\FornecedorModel;
use App\Models\ProdutoModel;
use CodeIgniter\RESTful\ResourceController;

class Produto extends ResourceController{

    private $produto;
    private $empresa;

    protected $format = 'json';

    public function __construct(){
        
        $this->produto = new ProdutoModel();
        $this->fornecedor = new FornecedorModel();
        $this->categoria = new CategoriaModel();
        $this->empresa = new EmpresaModel();

        helper(['functions_helpers']);
    }

    public function getProducts(){
        $dados = $this->request->getGet();

        $isCompany = $this->empresa->getCompany(['emp_key' => $dados['token'], 'emp_ativo' => 1]);

        if(empty($isCompany)){
            return $this->respond(['status' => false, 'msg' => 'Empresa não ativa, entre em contato com o desenvolvedor!'], 400, 'Error');
        }

        $products = $this->produto->findAllProduct([
            'pro_disponivel' => 1, 
            'produto.emp_id' => $isCompany->emp_id, 
            'categoria.cat_id' => $dados['cat_id']]);
        
        return $this->respond($products, 200, 'Ok');
    }


}