<?php

namespace App\Entities\Cartao;

use App\Entities\Pessoa\Cliente;
use App\Entities\Uuid\Uuid;
use App\Models\CartaoModel;
use App\Models\CartaoPessoaModel;

class Cartao{

    private $car_id;
    private $car_numero;
    private $car_validade;
    private $car_cod_seguranca;
    private $car_nome_impresso;
    private $car_tipo;

    public function __construct($car_id = null, string $car_numero = null, $car_validade = null, string $car_cod_seguranca = null, string $car_nome_impresso = null, string $car_tipo = null){

        $this->car_id = $car_id;
        $this->car_numero = $car_numero;
        $this->car_validade = $car_validade;
        $this->car_cod_seguranca = $car_cod_seguranca;
        $this->car_nome_impresso = $car_nome_impresso;
        $this->car_tipo = $car_tipo;

        helper('functions_helpers');
    }

    public function setCarId($car_id){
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
        $this->car_tipo = $car_tipo;
    }

    public function getCarId(){
        return $this->car_id;
    }

    public function getCarNumero(){
        return $this->car_numero;
    }

    public function getCarValidade(){
        return $this->car_validade;
    }

    public function getCarCodSeguranca(){
        return $this->car_cod_seguranca;
    }

    public function getCarNome(){
        return $this->car_nome_impresso;
    }

    public function getCarTipo(){
        return $this->car_tipo;
    }

    public function salvarCartao(Cartao $cartao, Cliente $cliente, Uuid $uuid):array{

        $cartaoModel = new CartaoModel();

        $this->setCarNumero($cartao->getCarNumero());
        $this->setCarValidade($cartao->getCarValidade());
        $this->setCarCodSeguranca($cartao->getCarCodSeguranca());
        $this->setCarNome(strtoupper($cartao->getCarNome()));
        $this->setCarTipo(strtolower($cartao->getCarTipo()));

        if($cartaoModel->isDuplicado($this->getCarNumero())){
            return ['status' => false, "msg" => "Cartão ja cadastrado no sistema!"];
        }
        else if($cartaoModel->newCard($cartao)){

            $cartaoPessoaModel = new CartaoPessoaModel();

            $this->setCarId($cartaoModel->getInsertID());

            if($cartaoPessoaModel->newPeopleCard($this, $cliente, $uuid)){
                return ['status'=> true, 'msg' => 'Cartão adicionado com sucesso!'];
            }
            else{
                return ['status'=> false, 'msg' => 'Falha ao cadastrar cartão!'];
            }
        }
        else{
            return ['status'=> false, 'msg' => 'Falha ao cadastrar cartão!'];
        }
    }

    public function buscarCartao(int $car_id, int $pes_id):array{

        if(empty($car_id) || empty($pes_id)){
            return ['status' => false, 'msg' => 'Cartão não informado'];
        }

        $cartaoModel = new CartaoModel();

        $buscaCartao = $cartaoModel->getCard(['car_id' => $car_id, 'cartao_pessoa.pes_id' => $pes_id]);

        return array(
            "car_id" => Cryptography('encrypt', $buscaCartao->getCarId()),
            "car_numero" => mascara_cartao(Cryptography('decrypt', $buscaCartao->getCarNumero())),
            "car_validade" => getDataBR(Cryptography('decrypt', $buscaCartao->getCarValidade())),
            "car_titular" => Cryptography('decrypt', $buscaCartao->getCarNome()),
            "car_tipo" => ucfirst($buscaCartao->getCarTipo())
        );
    }

    public function listarCartao(int $pes_id):array{
        if(empty($pes_id)){
            return ['status' => false, 'msg' => 'Nenhum cartão encontrado para esse cliente'];
        }

        $cartaoModel = new CartaoModel();        

        $listaCartao = $cartaoModel->getListCard(['cartao_pessoa.pes_id' => $pes_id]);

        $resp = [];

        if(empty($listaCartao)){
            $resp['status'] = false;
            $resp['msg'] = "Nenhum cartão encontrado";
        }
        else{
            $l = 0;

            $resp['status'] = true;

            foreach($listaCartao as $cartao){
                $resp['data'][$l]['car_id'] = Cryptography('encrypt', $cartao->getCarId());
                $resp['data'][$l]['car_numero'] = mascara_cartao(Cryptography('decrypt', $cartao->getCarNumero()));
                $resp['data'][$l]['car_validade'] = getDataBR(Cryptography('decrypt', $cartao->getCarValidade()));
                $resp['data'][$l]['car_titular'] = Cryptography('decrypt',$cartao->getCarNome());
                $resp['data'][$l]['car_titular'] = ucfirst($cartao->getCarTipo());

                $l++;
            }
        }

        return $resp;
    }

    public function excluirCartao(int $car_id, int $pes_id):array{
        
        if(empty($car_id) || empty($pes_id)){
            return ['status' => false, 'msg' => "Cartão não informado"];
        }

        $cartaoPessoaModel = new CartaoPessoaModel();

        $cartaoPessoaModel->deletePeopleCard($car_id, $pes_id);

        return ['status' => true, 'msg' => "Cartão removido com sucesso"];
    }
}