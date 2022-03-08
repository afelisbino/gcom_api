<?php

namespace App\Entities\Pessoa;

class Pessoa{

    private $pes_id;
    private $pes_nome;
    private $pes_doc;
    private $pes_tipo;

    public function __construct($pes_id = null, $pes_nome = null, $pes_doc = null, $pes_tipo = null){

        $this->pes_id = $pes_id;
        $this->pes_nome = $pes_nome;
        $this->pes_doc = $pes_doc;
        $this->pes_tipo = $pes_tipo;

        helper('functions_helpers');
    }

    protected function setPesId(int $pes_id):void{
        $this->pes_id = $pes_id;
    }

    protected function setPesNome(string $pes_nome):void{
        $this->pes_nome = Cryptography('encrypt', $pes_nome);
    }

    protected function setPesDoc(string $pes_doc):void{
        $this->pes_doc = Cryptography('encrypt', $pes_doc);
    }

    protected function setPesTipo(string $pes_tipo):void{
        $this->pes_tipo = $pes_tipo;
    }

    public function getPesId(){
        return $this->pes_id;
    }

    public function getPesNome(){
        return $this->pes_nome;
    }

    public function getPesDoc(){
        return $this->pes_doc;
    }

    public function getPesTipo(){
        return $this->pes_tipo;
    }
}