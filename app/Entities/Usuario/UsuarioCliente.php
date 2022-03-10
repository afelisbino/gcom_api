<?php

namespace App\Entities\Usuario;

use App\Entities\Email\Email;
use App\Entities\Uuid\Uuid;
use App\Libraries\Uuid as LibrariesUuid;
use App\Models\UsuarioClienteModel;
use CodeIgniter\Config\Services;

class UsuarioCliente extends Usuario{

    public function __construct($usu_id = null, string $usu_nome = null, string $usu_senha = null)
    {
        parent::__construct($usu_id, $usu_nome, $usu_senha);

        helper('functions_helpers');
    }

    public function salvarUsuario(UsuarioCliente $usuarioCliente, int $pes_id, int $emp_id):array{

        $this->setUsuNome($usuarioCliente->getUsuNome());
        $this->setUsuSenha($usuarioCliente->getUsuSenha());

        $usuarioClienteModel = new UsuarioClienteModel();

        $uuidEntitie = new Uuid();
        $uuidUser = $uuidEntitie->salvaChave();

        $salvaUsuario = $usuarioClienteModel->newUser($this, $emp_id, $uuidUser->getUuidId(), $pes_id);

        if($salvaUsuario){
            return ['status' => true, 'msg' => "Usuario cadastrado com sucesso!"];
        }
        else{
            return ['status' => false, 'msg' => "Falha ao cadastrar usuario!"];
        }
    }

    public function alterarSenha(Usuario $usuario, Email $email):array{
        
        if(!valid_email($email->getEmlEmail())){
            return ['status' => false, 'msg' => "Email inválido!"];
        }

        $whereEmailPessoa = ['eml_email' => Cryptography('encrypt', $email->getEmlEmail())];

        $usuarioClienteModel = new UsuarioClienteModel();

        $recuperaEmailCliente = $usuarioClienteModel->getUserEmail($whereEmailPessoa);

        if(empty($recuperaEmailCliente->getUsuId())){
            return ['status' => false, 'msg' => "Email não encontrado!"];
        }

        $this->setUsuSenha($usuario->getUsuSenha());
        $this->setUsuId($recuperaEmailCliente->getUsuId());

        if($usuarioClienteModel->updatePassword($this)){
            return ['status' => true, 'msg' => 'Senha alterado com sucesso!'];
        }
        else{
            return ['status' => false, 'msg' => 'Falha ao alterar a senha!'];
        }
    }

    public function autenticarUsuario(Usuario $usuario, int $emp_id):array{
        
        $this->setUsuSenha($usuario->getUsuSenha());
        $this->setUsuNome($usuario->getUsuNome());

        $usuarioClienteModel = new UsuarioClienteModel();

        $validaUsuarioCliente = $usuarioClienteModel->authenticateUser($emp_id, $this);

        if($validaUsuarioCliente){
            if(Services::session()->has('Token-User')){
                $tokenUser = Services::session()->get('Token-User');                
            }
            else{
                $tokenUser = LibrariesUuid::v4();
                Services::session()->set('Token-User', $tokenUser);
            }

            return ['status' => true, 'msg' => "Usuario autenticado com sucesso", 'token_user' => $tokenUser];
        }
        else{
            return ['status' => false, 'msg' => "Usuario ou senha incorreto"];
        }
    }

    public function encerrarSessao():void{
        Services::session()->remove('usuarioCliente');
        Services::session()->remove('sistema');
        Services::session()->remove('Token-User');
        Services::session()->destroy();
    }
}