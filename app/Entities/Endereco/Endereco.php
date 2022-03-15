<?php

namespace App\Entities\Endereco;

use App\Entities\Pessoa\Cliente;
use App\Entities\Uuid\Uuid;
use App\Models\EnderecoModel;
use App\Models\EnderecoPessoaModel;

class Endereco{

    private $end_id;
    private $end_logradouro;
    private $end_numero;
    private $end_bairro;
    private $end_complemento;
    private $end_cep;
    private $end_cidade;
    private $end_estado;

    public function __construct($end_id = null, string $end_logradouro = null, string $end_numero = null, string $end_bairro = null, string $end_complemento = null, string $end_cep = null, string $end_cidade = null, string $end_estado = null){

        $this->end_id = $end_id;
        $this->end_logradouro = $end_logradouro;
        $this->end_numero = $end_numero;
        $this->end_bairro = $end_bairro;
        $this->end_complemento = $end_complemento;
        $this->end_cep = $end_cep;
        $this->end_cidade = $end_cidade;
        $this->end_estado = $end_estado;

        helper('functions_helpers');
    }

    protected function setEndId(string $end_id):void{
        $this->end_id = $end_id;
    }

    protected function setEndLogradouro(string $end_logradouro):void{
        $this->end_logradouro = Cryptography('encrypt', $end_logradouro);
    }

    protected function setEndNumero(string $end_numero):void{
        $this->end_numero = Cryptography('encrypt', $end_numero);
    }

    protected function setEndBairro(string $end_bairro):void{
        $this->end_bairro = Cryptography('encrypt', $end_bairro);
    }

    protected function setEndComplemento(string $end_complemento):void{
        $this->end_complemento = Cryptography('encrypt', $end_complemento);
    }

    protected function setEndCep(string $end_cep):void{
        $this->end_cep = Cryptography('encrypt', $end_cep);
    }

    protected function setEndCidade(string $end_cidade):void{
        $this->end_cidade = Cryptography('encrypt', $end_cidade);
    }

    protected function setEndEstado(string $end_estado):void{
        $this->end_estado = Cryptography('encrypt', $end_estado);
    }

    public function getEndId(){
        return $this->end_id;
    }

    public function getEndLogradouro(){
        return $this->end_logradouro;
    }

    public function getEndNumero(){
        return $this->end_numero;
    }

    public function getEndBairro(){
        return $this->end_bairro;
    }

    public function getEndComplemento(){
        return $this->end_complemento;
    }

    public function getEndCep(){
        return $this->end_cep;
    }

    public function getEndCidade(){
        return $this->end_cidade;
    }

    public function getEndEstado(){
        return $this->end_estado;
    }


    public function salvarEndereco(Uuid $uuid, Cliente $cliente, Endereco $endereco):array{

        $this->setEndLogradouro($endereco->getEndLogradouro());
        $this->setEndNumero($endereco->getEndNumero());
        $this->setEndCidade($endereco->getEndCidade());
        $this->setEndEstado($endereco->getEndEstado());
        $this->setEndBairro($endereco->getEndBairro());
        $this->setEndCep(somenteNumeros($endereco->getEndCep()));

        if(!empty($endereco->getEndComplemento())){
            $this->setEndComplemento($endereco->getEndComplemento());
        }
        
        $enderecoModel = new EnderecoModel();

        $enderecoModel->newAddress($this);

        $enderecoPessoaModel = new EnderecoPessoaModel();

        $salvaEnderecoCliente = $enderecoPessoaModel->newPeopleAddress($cliente->getPesId(), $uuid->getUuidId(), $enderecoModel->getInsertID());

        if($salvaEnderecoCliente){
            return ['status' => true, 'msg' => 'Endereço salvo com sucesso'];
        }
        else{
            return ['status' => false, 'msg' => 'Falha ao salvar endereço!'];
        }
    }

    public function alterarEndereco(Endereco $endereco):array{

        $this->setEndId($endereco->getEndId());
        $this->setEndLogradouro($endereco->getEndLogradouro());
        $this->setEndNumero($endereco->getEndNumero());
        $this->setEndCidade($endereco->getEndCidade());
        $this->setEndEstado($endereco->getEndEstado());
        $this->setEndBairro($endereco->getEndBairro());
        $this->setEndCep(somenteNumeros($endereco->getEndCep()));
        
        if(!empty($endereco->getEndComplemento())){
            $this->setEndComplemento($endereco->getEndComplemento());
        }

        $enderecoModel = new EnderecoModel();

        $alteraEnderecoCliente = $enderecoModel->updateAddress($this);

        if($alteraEnderecoCliente){
            return ['status' => true, 'msg' => 'Endereço alterado com sucesso'];
        }
        else{
            return ['status' => false, 'msg' => 'Falha ao alterar endereço!'];
        }
    }

    public function buscarEndereco(Array $filtros):array{

        $enderecoModel = new EnderecoModel();

        $recuperaEndereco = $enderecoModel->getAddress(['endereco.end_id' => $filtros['end_id'], 'endereco_pessoa.pes_id' => $filtros['pes_id']]);

        if(empty($recuperaEndereco->getEndId())){
            $resp['status'] = false;
            $resp['msg'] = "Nenhum endereço encontrado!";
        }
        else{
            $resp['status'] = true;
            $resp['data'] = [
                'id' => Cryptography('encrypt', $recuperaEndereco->getEndId()),
                'end_logradouro' => Cryptography('decrypt', $recuperaEndereco->getEndLogradouro()),
                'end_numero' => Cryptography('decrypt', $recuperaEndereco->getEndNumero()),
                'end_bairro' => Cryptography('decrypt', $recuperaEndereco->getEndBairro()),
                'end_cidade' => Cryptography('decrypt', $recuperaEndereco->getEndCidade()),
                'end_estado' => Cryptography('decrypt', $recuperaEndereco->getEndEstado()),
                'end_cep' => mascara_cep(Cryptography('decrypt', $recuperaEndereco->getEndCep())),
                'end_complemento' => Cryptography('decrypt', $recuperaEndereco->getEndComplemento()),
            ];
        }

        return $resp;
    }

    public function excluirEndereco(int $end_id, int $pes_id):array{
        $enderecoPessoaModel = new EnderecoPessoaModel();

        $enderecoPessoaModel->deletePeopleAddress($end_id, $pes_id);

        return ['status' => true, 'msg' => 'Endereço excluido com sucesso'];
    }

    public function listarEndereco(array $filtros = []):array{

        if(empty($filtros['pes_id']) || !isset($filtros['pes_id'])){
            return ['status' => false, 'msg' => 'Cliente não encontrado'];
        }

        $enderecoPessoaModel = new EnderecoPessoaModel();

        $listaEnderecoPessoa = $enderecoPessoaModel->listAddress(['endereco_pessoa.pes_id' => $filtros['pes_id']]);

        $resp = [];        

        if(!empty($listaEnderecoPessoa)){
            $resp['status'] = true;
            $l = 0;

            foreach ($listaEnderecoPessoa as $endereco){

                $resp['data'][$l]['id'] = Cryptography('encrypt', $endereco->getEndId());
                $resp['data'][$l]['end_logradouro'] = Cryptography('decrypt', $endereco->getEndLogradouro());
                $resp['data'][$l]['end_numero'] = Cryptography('decrypt', $endereco->getEndNumero());
                $resp['data'][$l]['end_bairro'] = Cryptography('decrypt', $endereco->getEndBairro());
                $resp['data'][$l]['end_cidade'] = Cryptography('decrypt', $endereco->getEndCidade());
                $resp['data'][$l]['end_estado'] = Cryptography('decrypt', $endereco->getEndEstado());
                $resp['data'][$l]['end_cep'] = mascara_cep(Cryptography('decrypt', $endereco->getEndCep()));
                $resp['data'][$l]['end_complemento'] = Cryptography('decrypt', $endereco->getEndComplemento());

                $l++;
            }
        }
        else{ 
            $resp['status'] = false;
            $resp['msg'] = "Nenhum endereço cadastrado";
        }

        return $resp;
    }
}