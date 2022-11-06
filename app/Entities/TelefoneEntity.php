<?php

namespace App\Entities;

use App\Models\TelefoneModel;

class TelefoneEntity {

    private $tel_id;
    private $tel_numero;
    private PessoaEntity $pessoa;

    public function __construct(
        int $tel_id = 0,
        $tel_numero = null,
        PessoaEntity $pessoa
    )
    {
        $this->tel_id = $tel_id;
        $this->tel_numero = $tel_numero;
        $this->pessoa = $pessoa;
    }

    /**
     * Get the value of tel_id
     */ 
    public function getTel_id()
    {
        return $this->tel_id;
    }

    /**
     * Set the value of tel_id
     *
     * @return  self
     */ 
    public function setTel_id($tel_id)
    {
        $this->tel_id = $tel_id;

        return $this;
    }

    /**
     * Get the value of tel_numero
     */ 
    public function getTel_numero()
    {
        return $this->tel_numero;
    }

    /**
     * Set the value of tel_numero
     *
     * @return  self
     */ 
    public function setTel_numero($tel_numero)
    {
        $this->tel_numero = $tel_numero;

        return $this;
    }

    /**
     * Get the value of pessoa
     */ 
    public function getPessoa()
    {
        return $this->pessoa;
    }

    /**
     * Set the value of pessoa
     *
     * @return  self
     */ 
    public function setPessoa($pessoa)
    {
        $this->pessoa = $pessoa;

        return $this;
    }

    public function novoTelefone(TelefoneEntity $telefoneEntity){
        $telefoneModel = new TelefoneModel();

        $dadosTelefone = [
            'tel_numero' => $telefoneEntity->getTel_numero(),
            'pes_id' => $telefoneEntity->getPessoa()->getPesId()
        ];

        return $telefoneModel->save($dadosTelefone);
    }
}