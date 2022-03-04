<?php

namespace App\Api\v3;

use App\Libraries\Uuid;
use App\Models\ClienteModel;
use App\Models\SistemaModel;
use App\Models\UuidModel;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;

class Cliente extends ResourceController{

    protected $format = 'json';

    private $recuperaSistema;

    public function __construct(){
        $sistema = new SistemaModel();
        $this->recuperaSistema = $sistema->getSistema(Services::request()->getHeaderLine("Access-Token"));
    }

    public function newClient(){
        $dados = $this->request->getPost();

        $novoCliente = new ClienteModel(null, $dados['pes_nome'], $dados['pes_doc'], null, $this->recuperaSistema->emp_id);

        $cliente = $novoCliente->salvarCliente($novoCliente);

        if($cliente['status']){
            return $this->respondCreated($cliente);
        }
        else{
            return $this->respond($cliente, 200, "Error");
        }
    }

    public function getClient(){
        helper('functions_helpers');

        $dados = $this->request->getGet();

        $filtros = ['pes_doc' => $dados['pes_doc'], 'emp_id' => $this->recuperaSistema->emp_id];

        $cliente = new ClienteModel();

        $recuperaCliente = $cliente->buscarCliente($filtros);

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

        $cliente = new ClienteModel();

        $recuperaCliente = $cliente->listarCliente($where);

        return $this->respond($recuperaCliente, 200, 'Sucesso');
    }
}