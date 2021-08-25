<?php

namespace App\Api\v2;

use App\Models\CategoriaModel;
use App\Models\EmpresaModel;
use CodeIgniter\RESTful\ResourceController;

class Categoria extends ResourceController{

    private $categoria;
    private $empresa;

    protected $format = 'json';

    public function __construct(){
        
        $this->categoria = new CategoriaModel();
        $this->empresa = new EmpresaModel();

        helper(['functions_helpers']);
    }

    public function getCategories(){
        $dados = $this->request->getGet();

        $isCompany = $this->empresa->getCompany(['emp_key' => $dados['token'], 'emp_ativo' => 1]);

        if(empty($isCompany)){
            return $this->respond(['status' => false, 'msg' => 'Empresa não ativa, entre em contato com o desenvolvedor!'], 400, 'Error');
        }

        $categories = $this->categoria->where(['emp_id' => $isCompany->emp_id])->orderBy('cat_nome', 'asc')->findAll();
        
        return $this->respond($categories, 200, 'Ok');
    }
}