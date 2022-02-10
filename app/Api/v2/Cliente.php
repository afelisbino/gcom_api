<?php

namespace App\Api\v2;

use App\Models\UsuarioClienteModel;
use App\Models\EmpresaModel;
use App\Models\PessoaModel;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;

class Usuario extends ResourceController{

    protected $format = 'json';

    private $usuarioCli;
    private $empresa;
    private $pessoa;
    private $validation;
    private $session;

    public function __construct(){
        helper('functions_helpers');

        $this->empresa = new EmpresaModel();
        $this->validation = Services::validation();
        $this->session = Services::session();
    }

    public function listClients(){
        $this->usuarioCli = new UsuarioClienteModel();
        $this->pessoa = new PessoaModel();

        $hasCompany = $this->empresa->getCompany(['emp_key' => $this->session->get('token_company'), 'emp_ativo' => 1]);

        if(empty($hasCompany)){
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        $ret = $this->usuarioCli->getAllUsers(['emp_id' => $hasCompany->emp_id]);

        $resp = array(
            'data' => array(),
            'recordsTotal' => count($ret),
            'recordsFiltered' => count($ret),
        );

        $l = 0;

        foreach ($ret as $obj){
            $pessoa = $this->pessoa->find($obj['pes_id']);

            $resp['data'][$l][] = ucwords($pessoa['pes_nome']);
            $resp['data'][$l][] = $pessoa['pes_email'];
            $resp['data'][$l][] = $pessoa['pes_telefone'];
            
            $l++;
        }

        return $this->respond($resp, 200, "Sucesso");
    }

    public function newClient(){
        $dados = $this->request->getPost();

        if(!isset($dados['emp_key']) || empty($dados['emp_key'])){
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor ou loja"], 202, "Ok");
        }
        else if(!isset($dados['ucl_usuario']) || empty($dados['ucl_usuario'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar usuario"], 202, "Ok");
        }
        else if(!isset($dados['ucl_senha']) || empty($dados['ucl_senha'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar senha"], 202, "Ok");
        }
        elseif(!isset($dados['pes_nome']) || empty($dados['pes_nome'])){
            return $this->respond(['status' => false, 'msg' => 'Informe seu nome'], 202, "Ok");
        }
        else if(!isset($dados['pes_telefone']) || empty($dados['pes_telefone'])){
            return $this->respond(['status' => false, 'msg' => 'Informe seu telefone'], 202, "Ok");
        }
        else if(!isset($dados['pes_email']) || empty($dados['pes_email'])){
            return $this->respond(['status' => false, 'msg' => 'Informe seu email'], 202, "Ok");
        }
        elseif ($this->validation->setRule('pes_email', 'Email', 'trim|required|valid_email')->withRequest($this->request)->run() === false){
            return $this->respond(['status' => false, 'msg' => $this->validation->getError()], 202, "Ok");
        }

        $hasCompany = $this->empresa->getCompany(['emp_key' => $dados['emp_key'], 'emp_ativo' => 1]);

        if(empty($hasCompany)){
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor ou loja"], 202, "Ok");
        }

        $this->pessoa = new PessoaModel();

        $hasPessoa = $this->pessoa->getPessoa(['pes_telefone' => $dados['pes_telefone'], 'pes_email' => $dados['pes_email']]);

        if(empty($hasPessoa)){
            if(!$this->pessoa->save(['pes_nome' => $dados['pes_nome'], 'pes_telefone' => somenteNumeros($dados['pes_telefone']), 'pes_email' => $dados['pes_email']])){
                return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor ou loja"], 202, "Ok");
            }
            else{
                $insert['pes_id'] = $this->pessoa->getInsertID();
            }
        }
        else{
            $insert['pes_id'] = $hasPessoa->pes_id;
        }

        $insert['emp_id'] = $hasCompany->emp_id;
        $insert['ucl_usuario'] = $dados['ucl_usuario'];
        $insert['ucl_senha'] = $dados['ucl_senha'];

        $this->usuarioCli = new UsuarioClienteModel();

        return $this->respondCreated($this->usuarioCli->saveUser($insert['ucl_usuario'], $insert['ucl_senha'], $insert['emp_id'], $insert['pes_id']));
    }

    public function editPersonalData(){
        $dados = $this->request->getRawInput();

        if(!isset($dados['emp_key']) || empty($dados['emp_key'])){
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor ou loja"], 202, "Ok");
        }
        elseif(!isset($dados['uuid_chave']) || empty($dados['uuid_chave'])){
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor ou loja"], 202, "Ok");
        }
        elseif(!isset($dados['pes_nome']) || empty($dados['pes_nome'])){
            return $this->respond(['status' => false, 'msg' => 'Informe seu nome'], 202, "Ok");
        }
        else if(!isset($dados['pes_telefone']) || empty($dados['pes_telefone'])){
            return $this->respond(['status' => false, 'msg' => 'Informe seu telefone'], 202, "Ok");
        }
        else if(!isset($dados['pes_email']) || empty($dados['pes_email'])){
            return $this->respond(['status' => false, 'msg' => 'Informe seu email'], 202, "Ok");
        }
        elseif ($this->validation->setRule('pes_email', 'Email', 'trim|required|valid_email')->withRequest($this->request)->run() === false){
            return $this->respond(['status' => false, 'msg' => $this->validation->getError()], 202, "Ok");
        }

        $hasCompany = $this->empresa->getCompany(['emp_key' => $dados['emp_key'], 'emp_ativo' => 1]);

        if(empty($hasCompany)){
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor ou loja"], 202, "Ok");
        }

        $this->usuarioCli = new UsuarioClienteModel();
        $user = $this->usuarioCli->getUser(['emp_id' => $hasCompany->emp_id, 'uuid_chave' => $dados['uuid_chave']]);

        if(empty($user)){
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor ou loja"], 202, "Ok");
        }

        $this->pessoa = new PessoaModel();
        if(!$this->pessoa->save(['pes_nome' => $dados['pes_nome'], 'pes_telefone' => somenteNumeros($dados['pes_telefone']), 'pes_email' => $dados['pes_email'], 'pes_id' => $user->pes_id])){
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor ou loja"], 202, "Ok");
        }
        else{
            return $this->respondUpdated(['status' => true, 'msg' => 'Dados pessoais alterado com sucesso!']);
        }
    }

    public function getUserEmail(){
        $dados = $this->request->getGet();

        if(!isset($dados['pes_email']) || empty($dados['pes_email'])){
            return $this->respond(['status' => false, 'msg' => 'Informe seu email'], 202, "Ok");
        }
        elseif ($this->validation->setRule('pes_email', 'Email', 'trim|required|valid_email')->withRequest($this->request)->run() === false){
            return $this->respond(['status' => false, 'msg' => $this->validation->getError()], 202, "Ok");
        }

        $this->pessoa = new PessoaModel();
        $hasPessoa = $this->pessoa->getPessoa(['pes_email' => $dados['pes_email']]);

        if(empty($hasPessoa)){
            return $this->respond(['status' => false, 'msg' =>"Email não localizado!"], 202, "Ok");
        }

        $this->usuarioCli = new UsuarioClienteModel();
        $hasUser = $this->usuarioCli->getUser(['pes_id' => $hasPessoa->pes_id]);

        if(empty($hasUser)){
            return $this->respond(['status' => false, 'msg' =>"Usuario não encontrado, tente novamente"], 202, "Ok");
        }
        else{
            return $this->respond(['status' => true, 'uuid_id' => $hasUser->uuid_chave]);
        }
    }

    public function editPasswordClient(){
        $dados =  $this->request->getRawInput();

        if(!isset($dados['uuid_chave']) || empty($dados['uuid_chave'])){
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor ou loja"], 202, "Ok");
        }
        else if(!isset($dados['ucl_senha']) || empty($dados['ucl_senha'])){
            return $this->respond(['status' => false, 'msg' => "Obrigatorio informar senha"], 202, "Ok");
        }

        $this->usuarioCli = new UsuarioClienteModel();
        $hasUser = $this->usuarioCli->getUser(['uuid_chave' => $dados['uuid_chave']]);

        if(!empty($hasUser)){
            return $this->respondUpdated($this->usuarioCli->updatePassUser($hasUser->ucl_id, $dados['ucl_senha']));
        }
        else{
            return $this->respond(['status' => false, 'msg' =>"Houve um erro interno, entra em contato com o desenvolvedor ou loja"], 202, "Ok");
        }
    }
}