<?php

namespace App\Api\v3;

use App\Entities\Cartao\Cartao;
use App\Entities\Pessoa\Cliente;
use App\Entities\Uuid\Uuid;
use CodeIgniter\Config\Services;
use CodeIgniter\RESTful\ResourceController;

class CartaoService extends ResourceController{

    protected $format = 'JSON';

    private $recuperaUsuario;

    public function __construct(){

        $this->recuperaUsuario = Services::session()->get('usuarioCliente');

        helper('functions_helpers');
    }

    public function newCard(){
        $dados = $this->request->getPost();

        if(empty($dados['car_numero']) || !isset($dados['car_numero'])){
            return $this->respond(['status' => false, 'msg' => 'Numero do cartão não informado'], 200, "Error");
        }
        else if(empty($dados['car_titular']) || !isset($dados['car_titular'])){
            return $this->respond(['status' => false, 'msg' => 'Titular do cartão não informado'], 200, "Error");
        }
        else if(empty($dados['car_validade']) || !isset($dados['car_validade'])){
            return $this->respond(['status' => false, 'msg' => 'Validade do cartão não informado'], 200, "Error");
        }
        else if(empty($dados['car_codigo']) || !isset($dados['car_codigo'])){
            return $this->respond(['status' => false, 'msg' => 'Codigo de segurança do cartão não informado'], 200, "Error");
        }
        else if(empty($dados['car_tipo']) || !isset($dados['car_tipo'])){
            return $this->respond(['status' => false, 'msg' => 'Tipo do cartão não informado'], 200, "Error");
        }
        else if(strtotime(getDataMysql($dados['car_validade'])) <= strtotime("now")){
            return $this->respond(['status' => false, 'msg' => "Validade do cartão inválido!"], 200, "Error");
        }

        $cartao = new Cartao(
            null,
            $dados['car_numero'],
            getDataMysql($dados['car_validade']),
            $dados['car_codigo'],
            $dados['car_titular'],
            $dados['car_tipo']
        );

        $cliente = new Cliente(
            $this->recuperaUsuario->pes_id
        );

        $uuid = new Uuid(
            $this->recuperaUsuario->uuid_id
        );

        $salvaCartao = $cartao->salvarCartao($cartao, $cliente, $uuid);

        return $this->respondCreated($salvaCartao, "Success");
    }

    public function deleteCard(){

        $dados = $this->request->getRawInput();

        if(empty($dados['car_id']) || !isset($dados['car_id'])){
            return $this->respond(['status' => false, 'msg' => 'Cartão não informado'], 200, "Error");
        }

        $cartao = new Cartao();

        $excluiCartao = $cartao->excluirCartao(Cryptography('decrypt', $dados['car_id']), $this->recuperaUsuario->pes_id);

        return $this->respondDeleted($excluiCartao, "Success");
    }

    public function listCards(){
        $cartao = new Cartao();

        $listaCartao = $cartao->listarCartao($this->recuperaUsuario->pes_id);

        return $this->respond($listaCartao, 200, "Success");
    }
}