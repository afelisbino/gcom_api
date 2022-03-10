<?php

namespace App\Api\v3;

use App\Entities\Email\Email;
use App\Entities\Pessoa\Cliente;
use App\Entities\Uuid\Uuid;
use CodeIgniter\Config\Services;
use CodeIgniter\RESTful\ResourceController;

class EmailService extends ResourceController{

    protected $format = 'JSON';

    private $recuperaUsuario;

    public function __construct(){

        $this->recuperaUsuario = Services::session()->get('usuarioCliente');

        helper('functions_helpers');
    }

    public function newEmail(){

        $dados = $this->request->getPost();

        if(empty($dados['eml_email']) || !isset($dados['eml_email'])){
            return $this->respond(['status' => false, 'msg' => 'Email não informado!'], 200, "Error");
        }

        $email = new Email(null, $dados['eml_email']);
        $cliente = new Cliente(
            $this->recuperaUsuario->pes_id,
            $this->recuperaUsuario->pes_nome,
            $this->recuperaUsuario->pes_doc,
            $this->recuperaUsuario->pes_tipo,
        );
        $uuid = new Uuid($this->recuperaUsuario->uuid_id);

        $salvaEmail = $email->salvarEmail($email, $cliente, $uuid);

        return $this->respondCreated($salvaEmail);

    }

    public function listEmail(){

        $email = new Email();

        $listaEmailCliente = $email->listarEmail($this->recuperaUsuario->pes_id);

        $resp = [
            'status' => false,
            'data' => []
        ];
        
        $l = 0;

        foreach ($listaEmailCliente as $email){
            $resp['status'] = true;
            $resp['data'][$l]['id'] = Cryptography('encrypt', $email->getEmlId());
            $resp['data'][$l]['email'] = Cryptography('decrypt', $email->getEmlEmail());

            $l++;
        }

        return $this->respond($resp, 200, "Sucesso");
    }

    public function getEmail(){
        $dados = $this->request->getGet();

        if(empty($dados['eml_id']) || !isset($dados['eml_id'])){
            return $this->respond(['status' => false, 'msg' => 'Email não informado!'], 200, "Error");
        }

        $email = new Email();

        $recuperaEmailCliente = $email->buscarEmail(Cryptography('decrypt', $dados['eml_id']), $this->recuperaUsuario->pes_id);

        $resp = [];

        if(!empty($recuperaEmailCliente->getEmlEmail())){
            $resp['status'] = true;
            $resp['data'] = ['id' => Cryptography('encrypt', $recuperaEmailCliente->getEmlId()),'email' => Cryptography('decrypt',$recuperaEmailCliente->getEmlEmail())]; 
        }
        else{
            $resp['status'] = false;
            $resp['msg'] = "Email não encontrado!";
        }

        return $this->respond($resp, 200, "Sucesso");
    }

    public function updateEmail(){

        $dados = $this->request->getRawInput();

        if(empty($dados['eml_id']) || !isset($dados['eml_id'])){
            return $this->respond(['status' => false, 'msg' => 'Email não informado!'], 200, "Error");
        }
        else if(empty($dados['eml_email']) || !isset($dados['eml_email'])){
            return $this->respond(['status' => false, 'msg' => 'Novo email não informado!'], 200, "Error");
        }

        $email = new Email(Cryptography('decrypt', $dados['eml_id']), $dados['eml_email']);

        $recuperaEmailCliente = $email->buscarEmail(Cryptography('decrypt', $dados['eml_id']), $this->recuperaUsuario->pes_id);

        if(!empty($recuperaEmailCliente->getEmlEmail())){

            $alteraEmailCliente = $email->alteraEmail($email);

            return $this->respondUpdated($alteraEmailCliente);
        }
        else{
            return $this->respond(['status' => false, 'msg' => 'Email não existe'], 200, "Error");
        }
    }

    public function deleteEmail(){

        $dados = $this->request->getRawInput();

        if(empty($dados['eml_id']) || !isset($dados['eml_id'])){
            return $this->respond(['status' => false, 'msg' => 'Email não informado!'], 200, "Error");
        }

        $email = new Email();

        $recuperaEmailCliente = $email->buscarEmail(Cryptography('decrypt', $dados['eml_id']), $this->recuperaUsuario->pes_id);

        if(!empty($recuperaEmailCliente->getEmlEmail())){

            $excluiEmailCliente = $email->excluirEmail(Cryptography('decrypt', $dados['eml_id']));

            return $this->respondUpdated($excluiEmailCliente);
        }
        else{
            return $this->respond(['status' => false, 'msg' => 'Email não existe'], 200, "Error");
        }
    }
}