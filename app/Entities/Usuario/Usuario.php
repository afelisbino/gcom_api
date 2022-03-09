<?php

namespace App\Entities\Usuario;

use App\Entities\Email\Email;

abstract class Usuario{

    private $usu_id;
    private $usu_nome;
    private $usu_senha;

    public function __construct(int $usu_id = null, string $usu_nome = null, string $usu_senha = null){

        $this->usu_id = $usu_id;
        $this->usu_nome = $usu_nome;
        $this->usu_senha = $usu_senha;
    }

    public function setUsuId(int $usu_id):void{
        $this->usu_id = $usu_id;
    }

    public function setUsuNome(string $usu_nome):void{
        $this->usu_nome = $usu_nome;
    }

    public function setUsuSenha(string $usu_senha):void{
        $this->usu_senha = md5($usu_senha);
    }

    public function getUsuId():int{
        return $this->usu_id;
    }

    public function getUsuNome():string{
        return $this->usu_nome;
    }

    public function getUsuSenha():string{
        return $this->usu_senha;
    }

    abstract function alterarSenha(Usuario $usuario, Email $email):array;

    abstract function autenticarUsuario(Usuario $usuario, int $emp_id):array;

    abstract function encerrarSessao():void;
}