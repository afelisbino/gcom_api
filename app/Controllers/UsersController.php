<?php

namespace App\Controllers;

use App\Models\EmpresaModel;
use App\Models\PessoaModel;
use App\Models\UsuarioFuncionarioModel;
use CodeIgniter\RESTful\ResourceController;

class UsersController extends ResourceController{

    private $usuarioFun;
    private $pessoa;
    private $empresa;

    public function __construct(){
        $this->usuarioFun = new UsuarioFuncionarioModel();
        $this->pessoa = new PessoaModel();
        $this->empresa = new EmpresaModel();

        helper('functions_helpers');
    }

    public function newEmployee(){
        $dados = $this->request->getPost();

        if(!isset($dados['fun_usuario']) || empty($dados['fun_usuario'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar usuario"], 202, "Ok");
        }
        else if(!isset($dados['fun_administrador']) || empty($dados['fun_administrador'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar tipo de usuario"], 202, "Ok");
        }
        else if(!isset($dados['fun_senha']) || empty($dados['fun_senha'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar senha"], 202, "Ok");
        }
        else if(!isset($dados['pes_nome']) || empty($dados['pes_nome'])){
            return $this->respond(['status' => false, 'msg' => 'Informe seu nome'], 202, "Ok");
        }

        $company = $this->empresa->getCompany(['emp_doc' => Cryptography('encrypt', $dados['emp_doc']), 'emp_ativo' => 1]);
                
        $emp_id = $company->emp_id;

        if(!$this->pessoa->save(['pes_nome' => $dados['pes_nome'], 'emp_id' => $emp_id])){
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor"], 400, "Erro");
        }

        $pes_id = $this->pessoa->getInsertID();

        return $this->respondCreated($this->usuarioFun->saveUser($dados['fun_usuario'], $dados['fun_senha'], $dados['fun_administrador'] == true ? 1 : 0, $emp_id, $pes_id));
    }
}