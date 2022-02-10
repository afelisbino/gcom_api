<?php

namespace App\Api\v1;

use App\Libraries\Logging;
use App\Models\CaixaModel;
use App\Models\SistemaModel;
use CodeIgniter\RESTful\ResourceController;

class Sistema extends ResourceController
{

    protected $format = 'json';

    private $sistema;

    public function __construct()
    {
        $this->logging = new Logging();
        $this->sistema = new SistemaModel();

        helper('functions_helpers');
    }

    public function addSystem($emp_nome, $emp_doc)
    {
        if (empty($emp_nome)) {
            return $this->respond(['status' => false, 'msg' => 'Nome da empresa não informado!'], 500, "Nome inválido");
        } else if (empty($emp_doc)) {
            return $this->respond(['status' => false, 'msg' => 'Documento da empresa não informado!'], 500, "Documento inválido");
        }


        if (strlen(somenteNumeros($emp_doc)) > 11) {
            if (!validaCnpj($emp_doc)) {
                return $this->respond(['status' => false, 'msg' => "CNPJ inválido"], 406, "Documento inválido");
            }
        } else {
            if (!validateCPF($emp_doc)) {
                return $this->respond(['status' => false, 'msg' => "CNPJ inválido"], 406, "Documento inválido");
            }
        }

        return $this->respondCreated($this->sistema->novoSistema($emp_doc, $emp_nome), "Sucesso");
        
    }
}
