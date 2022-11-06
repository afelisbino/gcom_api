<?php

namespace App\Api\v2;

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

        $this->emp_id = $recuperaSistema->emp_id;

        helper(['functions_helpers']);
    }

    public function getCategories()
    {
        $categories = $this->categoria->where(['emp_id' => $this->emp_id])->orderBy('cat_nome', 'asc')->findAll();

        return $this->respond($categories, 200, 'Ok');
    }
}
