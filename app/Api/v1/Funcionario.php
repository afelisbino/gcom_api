<?php

namespace App\Api\v1;

use App\Libraries\Logging;
use App\Models\UsuarioFuncionarioModel;
use App\Models\EmpresaModel;
use App\Models\PessoaModel;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;

class Funcionario extends ResourceController{

    protected $format = 'json';

    private $usuarioFun;
    private $empresa;
    private $pessoa;
    private $session;

    public function __construct(){
        helper('functions_helpers');

        $this->empresa = new EmpresaModel();
        $this->session = Services::session();
        $this->usuarioFun = new UsuarioFuncionarioModel();
        $this->pessoa = new PessoaModel();

        $isCompany = $this->empresa->getCompany(['emp_key' => $this->session->get('token_company'), 'emp_ativo' => 1]);
        
        if(empty($isCompany)){
            Logging::logSession('employee', "Empresa não ativa {$isCompany->emp_nome}. ({$_SESSION['REMOTE_ADDR']})", "error");

            return $this->respond(['status' => false, 'msg' => 'Empresa não ativa, entre em contato com o desenvolvedor!'], 400, 'Error');
        }

        $this->emp_id = $isCompany->emp_id;
    }

    public function listEmployee(){
        $ret = $this->usuarioFun->getAllUsers(['emp_id' => $this->emp_id]);

        $resp = array(
            'data' => array(),
            'recordsTotal' => count($ret),
            'recordsFiltered' => count($ret),
        );

        $l = 0;

        foreach ($ret as $obj){

            $opc = "<button onclick='buscarUsuario({$obj['fun_id']})' class='btn btn-primary'><span class='far fa-edit'></span></button>";
            $opc .= $obj['fun_ativo'] == 1 ? "<button onclick='desativarUsuario({$obj['fun_id']})' class='btn btn-danger'><span class='fas fa-lock'></span></button>" : "<button onclick='ativarUsuario({$obj['fun_id']})' class='btn btn-success'><span class='fas fa-lock-open'></span></button>";

            $resp['data'][$l][] = $opc;

            $pessoa = $this->pessoa->find($obj['pes_id']);

            $resp['data'][$l][] = ucwords($pessoa['pes_nome']);
            $resp['data'][$l][] = $obj['fun_usuario'];
            $resp['data'][$l][] = $obj['fun_administrador'] == 1 ? "Sim" : "Não";
            $resp['data'][$l][] = $obj['fun_ativo'] == 1 ? "Sim" : "Não";
            
            $l++;
        }

        return $this->respond($resp, 200, "Sucesso");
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
                
        if(!$this->pessoa->save(['pes_nome' => $dados['pes_nome'], 'emp_id' => $this->emp_id])){
            Logging::logSession('employee', "Pessoa não cadastrada: {$this->pessoa->errors()} - ({$_SESSION['REMOTE_ADDR']})", "error");

            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor"], 400, "Erro");
        }

        $pes_id = $this->pessoa->getInsertID();
        $emp_id = $this->emp_id;

        return $this->respondCreated($this->usuarioFun->saveUser($dados['fun_usuario'], $dados['fun_senha'], $dados['fun_administrador'] == true ? 1 : 0, $emp_id, $pes_id));
    }

    public function editEmployee(){
        $dados = $this->request->getRawInput();

        if(!isset($dados['fun_id']) || empty($dados['fun_id'])){
            return $this->respond(['status' => false, 'msg' => "Usuario não encontrado!"], 400, "Erro");
        }
        else if(!isset($dados['fun_usuario']) || empty($dados['fun_usuario'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar usuario"], 400, "Erro");
        }
        else if(!isset($dados['fun_administrador']) || empty($dados['fun_administrador'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar tipo de usuario"], 400, "Erro");
        }
        else if(!isset($dados['fun_senha']) || empty($dados['fun_senha'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar senha"], 400, "Erro");
        }
        else if(!isset($dados['pes_nome']) || empty($dados['pes_nome'])){
            return $this->respond(['status' => false, 'msg' => 'Informe seu nome'], 400, "Erro");
        }

        $hasPerson = $this->usuarioFun->find($dados['fun_id']);

        if(!$this->pessoa->save(['pes_id' => $hasPerson['pes_id'], 'pes_nome' => $dados['pes_nome']])){
            Logging::logSession('employee', "Pessoa não cadastrada: {$this->pessoa->errors()} - ({$_SESSION['REMOTE_ADDR']})", "error");
            
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor"], 400, "Error");
        }

        $alterFun = $this->usuarioFun->save([
            'fun_id' => $dados['fun_id'],
            'fun_usuario' => $dados['fun_usuario'],
            'fun_senha' => md5($dados['fun_senha']),
            'fun_administrador' => $dados['fun_administrador'] == true ? 1 : 0
        ]);

        if($alterFun){
            return $this->respondUpdated(['status' => true, 'msg' => "Usuario alterado com sucesso!"], 200, "Sucesso");
        }
        else{
            return $this->respond(['status' => false, 'msg' => "Erro ao alterar usuario"], 400, "Erro");
        }
    }

    public function getEmployee(){
        $dados = $this->request->getGet();

        $user = $this->usuarioFun->find($dados['fun_id']);
        $person = $this->pessoa->find($user['pes_id']);

        $resp['fun_id'] = $user['fun_id'];
        $resp['fun_usuario'] = $user['fun_usuario'];
        $resp['pes_nome'] = $person['pes_nome'];
        $resp['fun_administrador'] = $user['fun_administrador'];

        return $this->respond($resp, 200, "Ok");
    }

    public function editPasswordEmployee(){
        $dados = $this->request->getRawInput();

        if(!isset($dados['fun_usuario']) || empty($dados['fun_usuario'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar usuario"], 202, "Ok");
        }
        else if(!isset($dados['fun_senha']) || empty($dados['fun_senha'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar senha"], 202, "Ok");
        }

        $hasUser = $this->usuarioFun->getUser(['emp_id' => $this->emp_id, 'fun_usuario' => $dados['fun_usuario'], 'fun_ativo' => 1]);

        if(empty($hasUser)){
            return $this->respond(['status' => false, 'msg' =>"Usuario incorreto, tente novamente"], 202, "Ok");
        }

        return $this->respondUpdated($this->usuarioFun->updatePassUser($hasUser->fun_id, $dados['fun_senha']));
    }

    public function disableEmployee(){
        $dados = $this->request->getRawInput();

        if(!isset($dados['fun_id']) || empty($dados['fun_id'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar usuario"], 202, "Ok");
        }

        $hasUser = $this->usuarioFun->getUser(['emp_id' => $this->emp_id, 'fun_id' => $dados['fun_id'], 'fun_ativo' => 1]);

        if(empty($hasUser)){
            return $this->respond(['status' => false, 'msg' =>"Usuario incorreto ou já está desativado!"], 202, "Ok");
        }

        return $this->respondUpdated($this->usuarioFun->updateStatusUser($hasUser->fun_id, 0));
    }

    public function enableEmployee(){
        $dados = $this->request->getRawInput();

        if(!isset($dados['fun_id']) || empty($dados['fun_id'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar usuario"], 202, "Ok");
        }

        $hasUser = $this->usuarioFun->getUser(['emp_id' => $this->emp_id, 'fun_id' => $dados['fun_id'], 'fun_ativo' => 0]);

        if(empty($hasUser)){
            return $this->respond(['status' => false, 'msg' =>"Usuario incorreto ou já está desativado!"], 202, "Ok");
        }

        return $this->respondUpdated($this->usuarioFun->updateStatusUser($hasUser->fun_id, 1));
    }
}