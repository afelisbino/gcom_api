<?php

namespace App\Api\v3;

use App\Entities\Pessoa\Cliente;
use App\Entities\Telefone\Telefone;
use App\Entities\Uuid\Uuid;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;

class TelefoneService extends ResourceController{

    protected $format = 'JSON';

    private $recuperaUsuario;

    public function __construct(){

        $this->recuperaUsuario = Services::session()->get('usuarioCliente');

        helper('functions_helpers');
    }

    public function newPhone(){
        $dados = $this->request->getPost();

        if(empty($dados['tel_numero']) || !isset($dados['tel_numero'])){
            return $this->respond(['status' => false, 'msg' => "Numero do telefone não informado"], 200, "Error");
        }
        else if(empty($dados['tel_ddd']) || !isset($dados['tel_ddd'])){
            return $this->respond(['status' => false, 'msg' => "DDD do telefone não informado"], 200, "Error");
        }
        else if(empty($dados['tel_tipo']) || !isset($dados['tel_tipo'])){
            return $this->respond(['status' => false, 'msg' => "Tipo do telefone não informado"], 200, "Error");
        }

        $cliente = new Cliente($this->recuperaUsuario->pes_id);
        $uuid = new Uuid($this->recuperaUsuario->uuid_id);
        $telefoneCliente = new Telefone(
            null,
            $dados['tel_numero'],
            $dados['tel_ddd'],
            $dados['tel_tipo'],
            $dados['tel_whatsapp']
        );

        $salvaTelefoneCliente = $telefoneCliente->salvarTelefone($telefoneCliente, $cliente, $uuid);

        return $this->respondCreated($salvaTelefoneCliente, "Success");
    }

    public function updatePhone(){
        $dados = $this->request->getRawInput();

        if(empty($dados['tel_id']) || !isset($dados['tel_id'])){
            return $this->respond(['status' => false, 'msg' => "Telefone não informado"], 200, "Error");
        }
        else if(empty($dados['tel_numero']) || !isset($dados['tel_numero'])){
            return $this->respond(['status' => false, 'msg' => "Numero do telefone não informado"], 200, "Error");
        }
        else if(empty($dados['tel_ddd']) || !isset($dados['tel_ddd'])){
            return $this->respond(['status' => false, 'msg' => "DDD do telefone não informado"], 200, "Error");
        }
        else if(empty($dados['tel_tipo']) || !isset($dados['tel_tipo'])){
            return $this->respond(['status' => false, 'msg' => "Tipo do telefone não informado"], 200, "Error");
        }

        $telefoneCliente = new Telefone(
            Cryptography('decrypt', $dados['tel_id']),
            $dados['tel_numero'],
            $dados['tel_ddd'],
            $dados['tel_tipo'],
            $dados['tel_whatsapp']
        );

        $atualizaTelefoneCliente = $telefoneCliente->alterarTelefone($telefoneCliente);

        return $this->respondUpdated($atualizaTelefoneCliente, "Success");
    }

    public function deletePhone(){
        $dados = $this->request->getRawInput();

        if(empty($dados['tel_id']) || !isset($dados['tel_id'])){
            return $this->respond(['status' => false, 'msg' => "Telefone não informado"], 200, "Error");
        }

        $telefoneCliente = new Telefone();

        $excluirTelefone = $telefoneCliente->excluirTelefone(Cryptography('decrypt', $dados['tel_id']));

        return $this->respondDeleted($excluirTelefone, "Success");
    }

    public function getPhone(){
        $dados = $this->request->getGet();

        if(empty($dados['tel_id']) || !isset($dados['tel_id'])){
            return $this->respond(['status' => false, 'msg' => "Telefone não informado"], 200, "Error");
        }

        $telefoneCliente = new Telefone();

        $buscaTelefone = $telefoneCliente->buscarTelefone(Cryptography('decrypt', $dados['tel_id']));

        if(empty($buscaTelefone->getTelId())){
            $resp['status'] = false;
            $resp['msg'] = "Telefone não encontrado";

            return $this->respond($resp, 200, "Error");
        }
        else{
            $resp['status'] = true;
            $resp['data'] = [
                'tel_id' => Cryptography('encrypt', $buscaTelefone->getTelId()),
                'tel_numero' => ($buscaTelefone->getTelTipo() == 'movel') ? mascara_celular(Cryptography('decrypt',$buscaTelefone->getTelNumero())) : mascara_telefone(Cryptography('decrypt', $buscaTelefone->getTelNumero())),
                'tel_ddd' => $buscaTelefone->getTelDDD(),
                'tel_tipo' => $buscaTelefone->getTelTipo(),
                'tel_whatsapp' => $buscaTelefone->getTelWhatsApp()
            ];

            return $this->respond($resp, 200, "Success");
        }        
    }

    public function listPhone(){
        $telefoneCliente = new Telefone();

        $listarTelefone = $telefoneCliente->listarTelefone($this->recuperaUsuario->pes_id);

        return $this->respond($listarTelefone, 200, "Success");
    }
}