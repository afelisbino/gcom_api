<?php

namespace App\Api\v3;

use App\Models\CategoriaModel;
use App\Models\SistemaModel;
use CodeIgniter\RESTful\ResourceController;

class Categoria extends ResourceController
{

    private $categoria;
    private $sistema;

    private $emp_id;

    protected $format = 'json';

    public function __construct()
    {

        $this->categoria = new CategoriaModel();
        $this->sistema = new SistemaModel();

        $recuperaSistema = $this->sistema->getSistema($_GET['Token']);

        if (empty($recuperaSistema)) {
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        $this->emp_id = $recuperaSistema->emp_id;

        helper(['functions_helpers']);
    }

    public function getCategories()
    {
        $categories = $this->categoria->where(['emp_id' => $this->emp_id])->orderBy('cat_nome', 'asc')->findAll();

        return $this->respond($categories, 200, 'Ok');
    }
}
