<?php

namespace App\Api\v3;

use App\Entities\Email\Email;
use App\Entities\Usuario\UsuarioCliente;
use CodeIgniter\Config\Services;
use CodeIgniter\RESTful\ResourceController;

class Usuario extends ResourceController{

    protected $format = "json";

    private $recuperaSistema;

    public function __construct(){
        $this->recuperaSistema = Services::session()->get('sistema');

        helper('functions_helpers');
    }

    public function getAuthorization(){

        $dados = $this->request->getGet();

        if(empty($dados['usu_login']) || !isset($dados['usu_login'])){
            return $this->respond(['status' => false, 'msg' => "Usuario não informado"], 200, "Error");
        }
        else if(empty($dados['usu_senha']) || !isset($dados['usu_senha'])){
            return $this->respond(['status' => false, 'msg' => "Senha de usuario não informado"], 200, "Error");
        }

        $usuarioClienteEntitie = new UsuarioCliente(null, $dados['usu_login'], $dados['usu_senha']);

        $autorizaUsuario = $usuarioClienteEntitie->autenticarUsuario($usuarioClienteEntitie, $this->recuperaSistema->emp_id);

        return $this->respond($autorizaUsuario, 200, "Authorized");
    }

    public function logoutClient(){
        $usuarioClienteEntitie = new UsuarioCliente();

        $usuarioClienteEntitie->encerrarSessao();

        return $this->respond(['status' => true, 'msg' => 'Logout feito com sucesso!'], 200, "Sucesso");
    }

    public function setNewPassword(){
        $dados = $this->request->getRawInput();

        if(empty($dados['usu_senha']) || !isset($dados['usu_senha'])){
            return $this->respond(['status' => false, 'msg' => "Senha de usuario não informado"], 200, "Error");
        }
        else if(empty($dados['eml_email']) || !isset($dados['eml_email'])){
            return $this->respond(['status' => false, 'msg' => "Email não informado"], 200, "Error");
        }

        $usuarioClienteEntitie = new UsuarioCliente(null, null, $dados['usu_senha']);
        $emailClienteEntitie = new Email(null, $dados['eml_email']);

        $alteraSenhaUsuario = $usuarioClienteEntitie->alterarSenha($usuarioClienteEntitie, $emailClienteEntitie);

        return $this->respond($alteraSenhaUsuario, 200, "Sucesso");
    }
}