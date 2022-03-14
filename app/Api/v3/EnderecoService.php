<?php

namespace App\Api\v3;

use App\Entities\Endereco\Endereco;
use App\Entities\Pessoa\Cliente;
use App\Entities\Uuid\Uuid;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;

class EnderecoService extends ResourceController{

    protected $format = 'JSON';

    private $recuperaUsuario;

    public function __construct(){

        $this->recuperaUsuario = Services::session()->get('usuarioCliente');

        helper('functions_helpers');
    }

    public function newAddress(){

        $dados = $this->request->getPost();

        if(!isset($dados['end_logradouro']) || empty($dados['end_logradouro'])){
            return $this->respond(['status' => false, 'msg' => "Logradouro não informado!"], 200, "Error");
        }
        elseif(!isset($dados['end_numero']) || empty($dados['end_numero'])){
            return $this->respond(['status' => false, 'msg' => "Numero da casa não informado!"], 200, "Error");
        }
        elseif(!isset($dados['end_bairro']) || empty($dados['end_bairro'])){
            return $this->respond(['status' => false, 'msg' => "Bairro não informado!"], 200, "Error");
        }
        elseif(!isset($dados['end_cidade']) || empty($dados['end_cidade'])){
            return $this->respond(['status' => false, 'msg' => "Cidade não informado!"], 200, "Error");
        }
        elseif(!isset($dados['end_cep']) || empty($dados['end_cep'])){
            return $this->respond(['status' => false, 'msg' => "CEP não informado!"], 200, "Error");
        }
        elseif(!isset($dados['end_estado']) || empty($dados['end_estado'])){
            return $this->respond(['status' => false, 'msg' => "Estado não informado!"], 200, "Error");
        }

        $cliente = new Cliente($this->recuperaUsuario->pes_id);
        $uuid = new Uuid($this->recuperaUsuario->uuid_id);
        $enderecoCliente = new Endereco(
            null,
            $dados['end_logradouro'],
            $dados['end_numero'],
            $dados['end_bairro'],
            empty($dados['end_complemento']) ? null : $dados['end_complemento'],
            $dados['end_cep'],
            $dados['end_cidade'],
            $dados['end_estado']
        );

        $salvaEnderecoCliente = $enderecoCliente->salvarEndereco($uuid, $cliente, $enderecoCliente);

        if($salvaEnderecoCliente['status']){
            return $this->respondCreated($salvaEnderecoCliente, "Sucesso");
        }
        else{
            return $this->respondCreated($salvaEnderecoCliente, "Error");
        }
    }

    public function updateAddress(){

        $dados = $this->request->getRawInput();

        if(!isset($dados['end_id']) || empty($dados['end_id'])){
            return $this->respond(['status' => false, 'msg' => "Endereço não informado"], 200, "Error");
        }
        elseif(!isset($dados['end_logradouro']) || empty($dados['end_logradouro'])){
            return $this->respond(['status' => false, 'msg' => "Logradouro não informado!"], 200, "Error");
        }
        elseif(!isset($dados['end_numero']) || empty($dados['end_numero'])){
            return $this->respond(['status' => false, 'msg' => "Numero da casa não informado!"], 200, "Error");
        }
        elseif(!isset($dados['end_bairro']) || empty($dados['end_bairro'])){
            return $this->respond(['status' => false, 'msg' => "Bairro não informado!"], 200, "Error");
        }
        elseif(!isset($dados['end_cidade']) || empty($dados['end_cidade'])){
            return $this->respond(['status' => false, 'msg' => "Cidade não informado!"], 200, "Error");
        }
        elseif(!isset($dados['end_cep']) || empty($dados['end_cep'])){
            return $this->respond(['status' => false, 'msg' => "CEP não informado!"], 200, "Error");
        }
        elseif(!isset($dados['end_estado']) || empty($dados['end_estado'])){
            return $this->respond(['status' => false, 'msg' => "Estado não informado!"], 200, "Error");
        }

        $enderecoCliente = new Endereco(
            Cryptography('decrypt', $dados['end_id']),
            $dados['end_logradouro'],
            $dados['end_numero'],
            $dados['end_bairro'],
            $dados['end_complemento'],
            $dados['end_cep'],
            $dados['end_cidade'],
            $dados['end_estado']
        );

        $alteraEnderecoCliente = $enderecoCliente->alterarEndereco($enderecoCliente);

        if($alteraEnderecoCliente['status']){
            return $this->respondCreated($alteraEnderecoCliente, "Sucesso");
        }
        else{
            return $this->respondCreated($alteraEnderecoCliente, "Error");
        }
    }

    public function deleteAddress(){
        $dados = $this->request->getRawInput();

        $enderecoCliente = new Endereco();

        $excluiEnderecoCliente = $enderecoCliente->excluirEndereco(Cryptography('decrypt', $dados['end_id']));

        if($excluiEnderecoCliente['status']){
            return $this->respondCreated($excluiEnderecoCliente, "Sucesso");
        }
        else{
            return $this->respondCreated($excluiEnderecoCliente, "Error");
        }
    }

    public function getAddress(){
        $dados = $this->request->getGet();

        if(!isset($dados['end_id']) || empty($dados['end_id'])){
            return $this->respond(['status' => false, 'msg' => "Endereço não informado"], 200, "Error");
        }

        $enderecoCliente = new Endereco();

        $buscaEnderecoCliente = $enderecoCliente->buscarEndereco(['end_id' => Cryptography('decrypt', $dados['end_id'])]);

        if(empty($buscaEnderecoCliente->getEndId())){
            $resp['status'] = false;
            $resp['msg'] = "Nenhum endereço encontrado!";

            return $this->respond($resp, 200, "Empty");
        }
        else{
            $resp['status'] = true;
            $resp['data'] = [
                'id' => Cryptography('encrypt', $buscaEnderecoCliente->getEndId()),
                'end_logradouro' => $buscaEnderecoCliente->getEndLogradouro(),
                'end_numero' => $buscaEnderecoCliente->getEndNumero(),
                'end_bairro' => $buscaEnderecoCliente->getEndBairro(),
                'end_cidade' => $buscaEnderecoCliente->getEndCidade(),
                'end_estado' => $buscaEnderecoCliente->getEndEstado(),
                'end_cep' => $buscaEnderecoCliente->getEndCep(),
                'end_complemento' => $buscaEnderecoCliente->getEndComplemento(),
            ];

            return $this->respond($resp, 200, "Success");
        }
    }

    public function listAddress(){
        $enderecoCliente = new Endereco();

        $listaEnderecoCliente = $enderecoCliente->listarEndereco(['pes_id' => $this->recuperaUsuario->pes_id]);

        if($listaEnderecoCliente['status']){

            $resp['status'] = true;
            $l = 0;

            foreach ($listaEnderecoCliente['data'] as $endereco){

                $resp['data'][$l]['id'] = Cryptography('encrypt', $endereco->getEndId());
                $resp['data'][$l]['end_logradouro'] = $endereco->getEndLogradouro();
                $resp['data'][$l]['end_numero'] = $endereco->getEndNumero();
                $resp['data'][$l]['end_bairro'] = $endereco->getEndBairro();
                $resp['data'][$l]['end_cidade'] = $endereco->getEndCidade();
                $resp['data'][$l]['end_estado'] = $endereco->getEndEstado();
                $resp['data'][$l]['end_cep'] = $endereco->getEndCep();
                $resp['data'][$l]['end_complemento'] = $endereco->getEndComplemento();

                $l++;
            }

            return $this->respond($resp, 200, "Sucesso");

        }
        else{
            return $this->respond($listaEnderecoCliente, 200, "Empty");
        }
    }
}