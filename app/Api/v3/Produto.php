<?php

namespace App\Api\v3;

use App\Models\CategoriaModel;
use App\Models\FornecedorModel;
use App\Models\ProdutoModel;
use App\Models\SistemaModel;
use CodeIgniter\RESTful\ResourceController;

class Produto extends ResourceController
{

    private $produto;
    private $sistema;

    private $emp_id;

    protected $format = 'json';

    public function __construct()
    {

        $this->produto = new ProdutoModel();
        $this->fornecedor = new FornecedorModel();
        $this->categoria = new CategoriaModel();
        $this->sistema = new SistemaModel();

        $recuperaSistema = $this->sistema->getSistema($_GET['Token']);

        if (empty($recuperaSistema)) {
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        $this->emp_id = $recuperaSistema->emp_id;

        helper(['functions_helpers']);
    }

    public function getProducts()
    {
        $dados = $this->request->getGet();

        $where = [
            'pro_disponivel' => 1,
            'produto.emp_id' => $this->emp_id,
        ];

        if (!empty($dados['cat_id'])) {
            $where['categoria.cat_id'] = $dados['cat_id'];
        }

        $products = $this->produto->findAllProduct($where);

        return $this->respond($products, 200, 'Ok');
    }
}
