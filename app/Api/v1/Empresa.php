<?php

namespace App\Api\v1;

use App\Models\EmpresaModel;
use CodeIgniter\RESTful\ResourceController;

class Empresa extends ResourceController{

    protected $format = 'json';

    private $empresa;

    public function __construct(){
        $this->empresa = new EmpresaModel();

        helper('functions_helpers');
    }

    public function newCompany(){
        $dados = $this->request->getPost();

        if(!isset($dados['emp_nome']) || empty($dados['emp_nome'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio nome da empresa!"], 202, "Ok");
        }
        if(!isset($dados['emp_doc']) || empty($dados['emp_doc'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio documento da empresa"], 202, "Ok");
        }

        if(strlen(somenteNumeros($dados['emp_doc'])) <= 11){
            if(!validateCPF(somenteNumeros($dados['emp_doc']))){
                return $this->respond(['status' => false, 'msg' => "Documento CPF inválido!"], 202, "Ok");
            }
        }
        else if(strlen(somenteNumeros($dados['emp_doc'])) > 11){
            if(!validaCnpj(somenteNumeros($dados['emp_doc']))){
                return $this->respond(['status' => false, 'msg' => "Documento CNPJ inválido!"], 202, "Ok");
            }
        }

        $hasEmpresa = $this->empresa->getCompany(['emp_doc' => Cryptography('encrypt', somenteNumeros($dados['emp_doc']))]);

        if(!empty($hasEmpresa)){
            return $this->respond(['status' => false, 'msg' => "Empresa já cadastrada"], 202, "Ok");
        }

        $emp_doc = Cryptography('encrypt', somenteNumeros($dados['emp_doc']));
        $emp_nome = $dados['emp_nome'];

        $saveCompany = $this->empresa->saveCompany($emp_doc, $emp_nome);

        if($saveCompany['status']){
            return $this->respondCreated($saveCompany, "Sucesso");
        }
        else{
            return $this->respond($saveCompany, "202", "Ok");
        }
    }
}