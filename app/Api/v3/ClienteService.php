<?php

namespace App\Api\v3;

use App\Entities\Empresa\Empresa;
use App\Entities\Pessoa\Cliente as PessoaCliente;
use App\Entities\Usuario\UsuarioCliente;
use App\Models\PessoaModel;
use CodeIgniter\Config\Services;
use CodeIgniter\RESTful\ResourceController;

class ClienteService extends ResourceController{

    protected $format = 'json';

    private $recuperaSistema;

    public function __construct(){
        $this->recuperaSistema = Services::session()->get('sistema');

        helper('functions_helpers');
    }

    public function newClient(){
        $dados = $this->request->getPost();

        if(empty($dados['pes_nome']) || !isset($dados['pes_nome'])){
            $this->respond(['status' => false, 'msg' => "Informar o nome do cliente!"], 200, "Error");
        }
        else if(empty($dados['pes_doc']) || !isset($dados['pes_doc'])){
            $this->respond(['status' => false, 'msg' => "Informar o documento do cliente!"], 200, "Error");
        }
        else if(empty($dados['usu_nome']) || !isset($dados['usu_nome'])){
            $this->respond(['status' => false, 'msg' => "Informar o usuario para o login!"], 200, "Error");
        }
        else if(empty($dados['usu_senha']) || !isset($dados['usu_senha'])){
            $this->respond(['status' => false, 'msg' => "Informar a senha para login!"], 200, "Error");
        }

        $clientePessoa = new PessoaCliente(null, $dados['pes_nome'], $dados['pes_doc'], null);
        $empresa = new Empresa($this->recuperaSistema->emp_id, $this->recuperaSistema->emp_nome, $this->recuperaSistema->emp_ativo, $this->recuperaSistema->emp_key, $this->recuperaSistema->emp_doc);
        $usuarioCliente = new UsuarioCliente(null, $dados['usu_nome'], $dados['usu_senha']);

        $salvaCliente = $clientePessoa->salvarCliente($clientePessoa, $empresa, $usuarioCliente);

        if($salvaCliente['status']){
            return $this->respondCreated($salvaCliente);
        }
        else{
            return $this->respond($salvaCliente, 200, "Error");
        }
    }

    public function getClient(){
       
        $dados = $this->request->getGet();

        if(empty($dados['pes_doc']) || !isset($dados['pes_doc'])){
            return $this->respond(['status' => false, 'msg' => "Informa o documento do cliente"], '200', 'Error');
        }

        $filtros = ['pes_doc' => Cryptography('encrypt', $dados['pes_doc']), 'emp_id' => $this->recuperaSistema->emp_id];

        $clienteModel = new PessoaModel();

        $recuperaCliente = $clienteModel->getPeople($filtros);

        if(!empty($recuperaCliente)){

            $resp['pes_nome'] = Cryptography('decrypt', $recuperaCliente->getPesNome());
            $resp['pes_doc'] = mascara_doc(cleanDoc(Cryptography('decrypt', $recuperaCliente->getPesDoc())));

            return $this->respond($resp, 200, 'Sucesso');
        }
        else{
            return $this->respond(['status' => false, 'msg' => "Nenhum cliente encontrado"], 200, 'Sucesso');
        }
    }

    public function getAllClient(){
        $where = ['pes_doc is not ' => null, 'emp_id' => $this->recuperaSistema->emp_id];

        $clienteModel = new PessoaModel();

        $recuperaCliente = $clienteModel->listPeople($where);

        $resp = [];

        if(!empty($recuperaCliente)){
            $resp['status'] = true;
            $l = 0;

            foreach($recuperaCliente as $cliente){
                $resp['data'][$l]['Nome'] = Cryptography('decrypt', $cliente->getPesNome());
                $resp['data'][$l]['Doc'] = mascara_doc(cleanDoc(Cryptography('decrypt', $cliente->getPesDoc())));

                $l++;
            }
        }
        else{
            $resp['status'] = false;
            $resp['msg'] = "Nenhum cliente encontrado";
        }
        
        return $this->respond($resp, 200, 'Sucesso');
    }
}