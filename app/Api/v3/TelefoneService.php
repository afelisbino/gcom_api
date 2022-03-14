<?php

namespace App\Api\v3;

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
    }
}