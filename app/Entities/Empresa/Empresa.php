<?php

namespace App\Entities\Empresa;

class Empresa{

    private $emp_nome;
    private $emp_id;
    private $emp_ativo;
    private $emp_doc;
    private $emp_key;

    public function __construct($emp_id = null, $emp_nome = null, $emp_ativo = null, $emp_key = null, $emp_doc = null){
        helper('functions_helpers');

        $this->emp_id = $emp_id;
        $this->emp_nome = $emp_nome;
        $this->emp_doc = $emp_doc;
        $this->emp_ativo = $emp_ativo;
        $this->emp_key = $emp_key;

    }

    protected function setEmpId(int $emp_id):void{
        $this->emp_id = $emp_id;
    }

    protected function setEmpNome(string $emp_nome):void{
        $this->emp_nome = $emp_nome;
    }

    protected function setEmpAtivo(int $emp_ativo):void{
        $this->emp_ativo = $emp_ativo;
    }

    protected function setEmpDoc(string $emp_doc):void{
        $this->emp_doc = Cryptography('encrypt', $emp_doc);
    }

    protected function setEmpKey(string $emp_key):void{
        $this->emp_key = $emp_key;
    }

    public function getEmpId():int{
        return $this->emp_id;
    }

    public function getEmpNome():string{
        return $this->emp_nome;
    }

    public function getEmpAtivo():bool{
        return $this->emp_ativo;
    }

    public function getEmpDoc():string{
        return Cryptography('decrypt', $this->emp_doc);
    }

    public function getEmpKey():string{
        return $this->emp_key;
    }
}