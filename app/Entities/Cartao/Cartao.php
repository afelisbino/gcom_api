<?php

namespace App\Entities\Cartao;

use App\Models\CartaoModel;

class Cartao{

    private $car_id;
    private $car_numero;
    private $car_validade;
    private $car_cod_seguranca;
    private $car_nome_impresso;
    private $car_tipo;

    public function __construct(int $car_id = null, string $car_numero = null, $car_validade = null, string $car_cod_seguranca = null, string $car_nome_impresso = null, string $car_tipo = null){

        $this->car_id = $car_id;
        $this->car_numero = $car_numero;
        $this->car_validade = $car_validade;
        $this->car_cod_seguranca = $car_cod_seguranca;
        $this->car_nome_impresso = $car_nome_impresso;
        $this->car_tipo = $car_tipo;

        helper('functions_helpers');
    }

    public function setCarId(int $car_id){
        $this->car_id = $car_id;
    }

    public function setCarNumero(string $car_numero){
        $this->car_numero = Cryptography('encrypt', $car_numero);
    }

    public function setCarValidade($car_validade){
        $this->car_validade = Cryptography('encrypt', $car_validade);
    }

    public function setCarCodSeguranca(string $car_cod){
        $this->car_cod_seguranca = Cryptography('encrypt', $car_cod);
    }

    public function setCarNome(string $car_nome){
        $this->car_nome_impresso = Cryptography('encrypt', $car_nome);
    }

    public function setCarTipo(string $car_tipo){
        $this->car_tipo = Cryptography('encrypt', $car_tipo);
    }

    public function getCarId():int{
        return $this->car_id;
    }

    public function getCarNumero():string{
        return $this->car_numero;
    }

    public function getCarValidade():string{
        return $this->car_validade;
    }

    public function getCarCodSeguranca():string{
        return $this->car_cod_seguranca;
    }

    public function getCarNome():string{
        return $this->car_nome_impresso;
    }

    public function getCarTipo():string{
        return $this->car_tipo;
    }

    public function salvarCartao(Cartao $cartao):array{

        if(empty($cartao->getCarNumero())){
            return ['status' => false, 'msg' => "Cartão não informado"];
        }
        else if(empty($cartao->getCarValidade())){
            return ['status' => false, 'msg' => "Validade do cartão não informado"];
        }
        else if(empty($cartao->getCarCodSeguranca())){
            return ['status' => false, 'msg' => "Codigo de segurança do cartão não informado"];
        }
        else if(empty($cartao->getCarNome())){
            return ['status' => false, 'msg' => "Nome do titular do cartão não informado"];
        }
        else if(empty($cartao->getCarTipo())){
            return ['status' => false, 'msg' => "Tipo do cartao não informado"];
        }

        $cartaoModel = new CartaoModel();

        $cartao->setCarNumero($cartao->getCarNumero());
        $cartao->setCarValidade(date('Y-m', $cartao->getCarValidade()));
        $cartao->setCarCodSeguranca($cartao->getCarCodSeguranca());
        $cartao->setCarNome(strtoupper($cartao->getCarNome()));
        $cartao->setCarTipo(strtolower($cartao->getCarTipo()));

        $cartaoModel->newCard($cartao);

        return ['status'=> true, 'msg' => 'Cartão adicionado com sucesso!'];
    }

    public function buscarCartao(int $car_id):Cartao{

        if(empty($car_id)){
            return new Cartao();
        }

        $cartaoModel = new CartaoModel();

        $where = ['car_id' => $car_id];

        $buscaCartao = $cartaoModel->getCard($where);

        return new Cartao(
            $buscaCartao->getCarId(),
            mascara_cartao(Cryptography('decrypt', $buscaCartao->getCarNumero())),
            getDataBR(Cryptography('decrypt', $buscaCartao->getCarValidade())),
            $buscaCartao->getCarCodSeguranca(),
            $buscaCartao->getCarNome(),
            ucfirst(Cryptography('decrypt', $buscaCartao->getCarTipo()))
        );
    }

    public function listarCartao(int $pes_id):array{
        if(empty($pes_id)){
            return ['status' => false, 'msg' => 'Nenhum cartão encontrado para esse cliente'];
        }

        $cartaoModel = new CartaoModel();        

        $where = ['pes_id' => $pes_id];

        $listaCartao = $cartaoModel->getListCard($where);

        $i = 0;
        $resp = [];

        $resp['status'] = true;

        foreach($listaCartao as $cartao){
            $resp['data'][$i] = new Cartao(
                $cartao->getCarId(),
                mascara_cartao(Cryptography('decrypt', $cartao->getCarNumero())),
                getDataBR(Cryptography('decrypt', $cartao->getCarValidade())),
                $cartao->getCarCodSeguranca(),
                $cartao->getCarNome(),
                ucfirst(Cryptography('decrypt', $cartao->getCarTipo()))
            );
        }

        return $resp;
    }

    public function excluirCartao(int $car_id):array{
        
        if(empty($car_id)){
            return ['status' => false, 'msg' => "Cartão não informado"];
        }

        $cartaoModel = new CartaoModel();

        $cartaoModel->deleteCard($car_id);

        return ['status' => true, 'msg' => "Cartão removido com sucesso"];
    }
}