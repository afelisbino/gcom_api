<?php

namespace App\Models;

use App\Models\Entities\EnderecoEntitiesModel;
use App\Models\Entities\EnderecoPessoaEntitiesModel;

class EnderecoModel{

    private $end_id;
    private $end_logradouro;
    private $end_numero;
    private $end_bairro;
    private $end_complemento;
    private $end_cep;
    private $end_cidade;
    private $end_estado;
    private $end_codigo;

    public function __construct(int $end_id = null, string $end_logradouro = null, string $end_numero = null, string $end_bairro = null, string $end_complemento = null, string $end_cep = null, string $end_cidade = null, string $end_estado = null){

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

    protected function setEndCodigo(string $end_codigo):void{
        $this->end_codigo = Cryptography('encrypt', $end_codigo);
    }

    public function getEndId():int{
        return $this->end_id;
    }

    public function getEndLogradouro():string{
        return $this->end_logradouro;
    }

    public function getEndNumero():string{
        return $this->end_numero;
    }

    public function getEndBairro():string{
        return $this->end_bairro;
    }

    public function getEndComplemento():string{
        return $this->end_complemento;
    }

    public function getEndCep():string{
        return $this->end_cep;
    }

    public function getEndCidade():string{
        return $this->end_cidade;
    }

    public function getEndEstado():string{
        return $this->end_estado;
    }

    public function getEndCodigo():string{
        return $this->end_codigo;
    }

    public function salvarEndereco(UuidModel $uuid, ClienteModel $cliente, EnderecoModel $endereco):array{

        $endereco->setEndLogradouro($endereco->getEndLogradouro());
        $endereco->setEndNumero($endereco->getEndNumero());
        $endereco->setEndEstado($endereco->getEndEstado());
        $endereco->setEndBairro($endereco->getEndBairro());
        $endereco->setEndCep(somenteNumeros(somenteNumeros($endereco->getEndCep())));
        $endereco->setEndComplemento($endereco->getEndComplemento());

        $entitieEndereco = new EnderecoEntitiesModel();

        $entitieEndereco->newAddress($endereco);

        $entitieEnderecoPessoa = new EnderecoPessoaEntitiesModel();

        $salvaEnderecoCliente = $entitieEnderecoPessoa->newPeopleAddress($cliente->getPesId(), $uuid->getUuidId(), $entitieEndereco->getInsertID());

        if($salvaEnderecoCliente){
            return ['status' => true, 'msg' => 'Endereço salvo com sucesso'];
        }
        else{
            return ['status' => false, 'msg' => 'Falha ao salvar endereço!'];
        }
    }

    public function alterarEndereco(EnderecoModel $endereco):void{

        $endereco->setEndLogradouro($endereco->getEndLogradouro());
        $endereco->setEndNumero($endereco->getEndNumero());
        $endereco->setEndEstado($endereco->getEndEstado());
        $endereco->setEndBairro($endereco->getEndBairro());
        $endereco->setEndCep(somenteNumeros($endereco->getEndCep()));
        $endereco->setEndComplemento($endereco->getEndComplemento());


        $entitieEndereco = new EnderecoEntitiesModel();

        $entitieEndereco->updateAddress($endereco);
    }

    public function buscarEndereco(Array $filtros):EnderecoModel{

        $entitieEndereco = new EnderecoEntitiesModel();

        $where['endereco.end_id'] = $filtros['end_id'];

        $recuperaEndereco = $entitieEndereco->getAddress($where);

        if(empty($recuperaEndereco->getEndId())){
            return $recuperaEndereco;
        }
        else{
            return new EnderecoModel(
                $recuperaEndereco->getEndId(),
                Cryptography('decrypt', $recuperaEndereco->getEndLogradouro()),
                Cryptography('decrypt', $recuperaEndereco->getEndNumero()),
                Cryptography('decrypt', $recuperaEndereco->getEndBairro()),
                Cryptography('decrypt', $recuperaEndereco->getEndComplemento()),
                mascara_cep(Cryptography('decrypt', $recuperaEndereco->getEndCep())),
                Cryptography('decrypt', $recuperaEndereco->getEndCidade()),
                Cryptography('decrypt', $recuperaEndereco->getEndEstado()),
            );
        }
    }

    public function excluirEndereco(int $end_id):array{
        $entitieEnderecoPessoa = new EnderecoPessoaEntitiesModel();

        $excluiEnderecoCliente = $entitieEnderecoPessoa->deletePeopleAddress($end_id);

        if($excluiEnderecoCliente){
            return ['status' => true, 'msg' => 'Endereço excluido com sucesso'];
        }
        else{
            return ['status' => false, 'msg' => 'Falha ao excluir endereço!'];
        }
    }

    public function listarEndereco(array $filtros = []):array{

        if(empty($filtro['pes_id']) || !isset($filtros['pes_id'])){
            return ['status' => false, 'msg' => 'Cliente não encontrado'];
        }

        $entitieEnderecoPessoa = new EnderecoPessoaEntitiesModel();

        $listaEnderecoPessoa = $entitieEnderecoPessoa->listAddress($filtros);

        $resp = [];
        $l = 0;

        if(!empty($listaEnderecoPessoa)){
            $resp['status'] = true;

            foreach($listaEnderecoPessoa as $endereco){

                $resp['data'][$l] = new EnderecoModel(
                    $endereco->getEndId(),
                    Cryptography('decrypt', $endereco->getEndLogradouro()),
                    Cryptography('decrypt', $endereco->getEndNumero()),
                    Cryptography('decrypt', $endereco->getEndBairro()),
                    Cryptography('decrypt', $endereco->getEndComplemento()),
                    mascara_cep(Cryptography('decrypt', $endereco->getEndCep())),
                    Cryptography('decrypt', $endereco->getEndCidade()),
                    Cryptography('decrypt', $endereco->getEndEstado()),
                );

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