<?php

namespace App\Api\v3;

use App\Models\ClienteModel;
use App\Models\PessoaBancoModel;
use App\Models\SistemaModel;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;

class Cliente extends ResourceController{

    protected $format = 'json';

    private $pessoaBanco;
    private $recuperaSistema;

    public function __construct(){
        $sistema = new SistemaModel();
        $this->recuperaSistema = $sistema->getSistema(Services::request()->getHeaderLine("Access-Token"));

        $this->pessoaBanco = new PessoaBancoModel();
    }

    public function newClient(){
        $dados = $this->request->getPost();

        $novoCliente = new ClienteModel();

        $cliente = $novoCliente->novoCliente($dados['pes_nome'], $dados['pes_doc'], $this->recuperaSistema->emp_id);

        if($cliente['status']){
            if($this->pessoaBanco->salvarCliente($novoCliente)){
                return $this->respondCreated(['status' => true, 'msg' => "Cliente salvo com sucesso!"]);
            }
            else{
                return $this->respond(['status' => false, 'msg' => "Falha ao salvar novo cliente!"], 200, "Error");
            }
        }
        else{
            return $this->respond($cliente, 200, "Error");
        }
    }

    public function getClient(){
        helper('functions_helpers');

        $dados = $this->request->getGet();

        $where = ['pes_doc' => Cryptography('encrypt', $dados['pes_doc']), 'emp_id' => $this->recuperaSistema->emp_id];

        $recuperaCliente = $this->pessoaBanco->buscarPessoa($where);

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
        helper('functions_helpers');

        $where = ['pes_doc is not ' => null, 'emp_id' => $this->recuperaSistema->emp_id];

        $recuperaCliente = $this->pessoaBanco->listarPessoa($where);

        if(!empty($recuperaCliente)){

            $resp = [];
            $l = 0;

            foreach($recuperaCliente as $cliente){
                $resp[$l]['pes_nome'] = Cryptography('decrypt', $cliente->getPesNome());
                $resp[$l]['pes_doc'] = mascara_doc(cleanDoc(Cryptography('decrypt', $cliente->getPesDoc())));

                $l++;
            }

            return $this->respond($resp, 200, 'Sucesso');
        }
        else{
            return $this->respond(['status' => false, 'msg' => "Nenhum cliente encontrado"], 200, 'Sucesso');
        }
    }
}