<?php

namespace App\Api\v1;

use App\Libraries\Logging;
use App\Libraries\Uuid;
use App\Models\EmpresaModel;
use App\Models\UsuarioClienteModel;
use App\Models\UsuarioFuncionarioModel;
use App\Models\UuidModel;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;

class Autenticacao extends ResourceController{

    protected $format = 'json';
    
    private $session;
    private $funcionario;
    private $cliente;
    private $empresa;
    private $uuid;
    private $logging;

    public function __construct(){
        $this->session = Services::session();
        $this->empresa = new EmpresaModel();
        $this->logging = new Logging();
        $this->uuid = new Uuid();

        helper('functions_helpers');
    }

    public function validConnectionToken(){
        $token = $this->request->getGet('token');
        $uuidModel = new UuidModel();

        if($this->uuid::is_valid($token)){
            if($this->session->has('token_connection')){
                if($this->session->get('token_connection') === $token){
                    $this->funcionario = new UsuarioFuncionarioModel();

                    $employee_uuid = $uuidModel->where(['uuid_chave' => $this->session->get('token_user')])->find();

                    if(!empty($employee_uuid)){
                        $employee = $this->funcionario->getUser(['uuid_id' => $employee_uuid[0]['uuid_id'], 'fun_ativo' => 1]);

                        if(!empty($employee)){
                            return $this->respond(['status' => true], 200, 'Sucesso');
                        }
                        else{
                            return $this->respond(['status' => false], 200, 'Sucesso');
                        }
                    }
                    else{
                        return $this->respond(['status' => false], 200, 'Sucesso');
                    }
                }
                else{
                    return $this->respond(['status' => false], 401, 'Error');
                }
            }
            else{
                return $this->respond(['status' => false], 401, 'Error');
            }
        }
        else{
            return $this->respond(['status' => false], 401, 'Error');
        }
        
    }

    public function loginEmployee(){
        $this->funcionario = new UsuarioFuncionarioModel();
        
        $dados = $this->request->getGet();

        if(!isset($dados['fun_usuario']) || empty($dados['fun_usuario'])){
            return $this->respond(['status' => false, 'msg' => 'Usuario inválido'], 400, 'Error');
        }
        else if(!isset($dados['fun_senha']) || empty($dados['fun_senha'])){
            return $this->respond(['status' => false, 'msg' => 'Senha inválida'], 400, 'Error');
        }

        $user = $dados['fun_usuario'];
        $password = $dados['fun_senha'];

        $isValidUser = $this->funcionario->loginUser($user, $password);

        if(!empty($isValidUser)){
            if($isValidUser->fun_ativo == 1){
                $company = $this->empresa->getCompany(['emp_id' => $isValidUser->emp_id]);

                $this->logging->logSession('auth/employee', "{$isValidUser->fun_usuario} - Login - {$_SERVER['REMOTE_ADDR']}", "info");

                $sessionUser = [
                    'token_user' => $isValidUser->uuid_chave,
                    'token_company' => $company->emp_key,
                    'token_connection' => $this->uuid::v4()
                ];

                $this->session->set($sessionUser);

                return $this->respond(['status' => true, 'msg' => 'Usuario autenticado com sucesso', 'token' => $sessionUser['token_connection'], 'usuario' => $isValidUser->pes_nome], 200, "Sucesso");
            }
            else{
                $this->logging->logSession('auth/employee', "{$isValidUser->fun_usuario} - Tentiva, usuario bloqueado - {$_SERVER['REMOTE_ADDR']}", "warning");

                return $this->respond(['status' => false, 'msg' => 'Usuario desativado, procura o administrador'], 200, "Ok");
            }
        }
        else{
            $this->logging->logSession('auth/employee', "Tentiva login do IP - {$_SERVER['REMOTE_ADDR']}", "error");

            return $this->respond(['status' => false, 'msg' => 'Usuario ou senha incorreto!'], 200, "Ok");
        }
    }

    public function logoutEmployee(){
        $this->logging->logSession('auth/employee', "Logout {$this->session->get('token_user')} - {$_SERVER['REMOTE_ADDR']}", "info");

        if($this->session->has('token_user')){
            $this->session->destroy();

            return $this->respond(['status' => true, 'msg' => 'Logout feito com sucesso'], 200, "Sucesso");
        }
        else{
            return $this->respond(['status' => false, 'msg' => 'Usuario não logado'], 200, "Sucesso");
        }
    }

    public function loginClient(){

        $dados = $this->request->getGet();

        if(!isset($dados['ucl_usuario']) || empty($dados['ucl_usuario'])){
            return $this->respond(['status' => false, 'msg' => 'Usuario inválido'], 400, 'Error');
        }
        else if(!isset($dados['ucl_senha']) || empty($dados['ucl_senha'])){
            return $this->respond(['status' => false, 'msg' => 'Senha inválida'], 400, 'Error');
        }
        else if(!isset($dados['emp_key']) || empty($dados['emp_key'])){
            return $this->respond(['status' => false, 'msg' => 'Erro interno, procure o administrador da loja'], 400, 'Error');
        }

        $company = $this->empresa->getCompany(['emp_key' => $dados['emp_key'], 'emp_ativo' => 1]);

        if(empty($company)){
            return $this->respond(['status' => false, 'msg' => 'Erro interno, procure o administrador da loja'], 400, 'Error');
        }

        $user = $dados['ucl_usuario'];
        $password = $dados['ucl_senha'];

        $this->cliente = new UsuarioClienteModel();
        $isValidUser = $this->cliente->loginUser($company->emp_id, $user, $password);

        if(!empty($isValidUser)){
            $this->logging->logSession('auth/client', "{$isValidUser->ucl_usuario} - Login - {$_SERVER['REMOTE_ADDR']}", "info");

            return $this->respond(['status' => true, 'msg' => 'Usuario autenticado com sucesso'], 200, "Sucesso");
        }
        else{
            $this->logging->logSession('auth/client', "Tentiva login do IP - {$_SERVER['REMOTE_ADDR']}", "error");

            return $this->respond(['status' => false, 'msg' => 'Usuario ou senha incorreto!'], 200, "Ok");
        }
    }

    public function logoutClient(){
        $this->logging->logSession('auth/client', "Logout {$this->session->get('token_user')} - {$_SERVER['REMOTE_ADDR']}", "info");

        $this->session->destroy();

        return $this->respond(['status' => true, 'msg' => 'Logout feito com sucesso'], 200, "Sucesso");
    }
}