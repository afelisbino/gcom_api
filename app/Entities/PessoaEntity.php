<?php

namespace App\Entities;

use App\Models\PessoaModel;

class PessoaEntity
{
    private $pes_id;
    private $pes_nome;
    private $emp_id;

    public function __construct(int $pes_id = 0, $pes_nome = null, int $emp_id = 0)
    {
        $this->pes_id = $pes_id;
        $this->pes_nome = $pes_nome;
        $this->emp_id = $emp_id;
    }

    public function getPesId()
    {
        return $this->pes_id;
    }

    public function getPesNome()
    {
        return $this->pes_nome;
    }

    public function novaPessoa(PessoaEntity $pessoaEntity)
    {
        $pessoaModel = new PessoaModel();

        $dadosPessoa = ['pes_nome' => $pessoaEntity->getPesNome(), 'emp_id' => $pessoaEntity->getEmp_id()];

        $pessoaModel->save($dadosPessoa);

        return new PessoaEntity($pessoaModel->getInsertID(), null, 0);
    }

    public function buscarDadosPessoa($telefone, $emp_id)
    {
        $pessoaModel = new PessoaModel();

        $dadosPessoa = $pessoaModel->getDadosPessoa($telefone, $emp_id);

        if (empty($dadosPessoa)) return [];

        $pessoaEntity = new PessoaEntity($dadosPessoa->pes_id, $dadosPessoa->pes_nome, 0);

        return [
            'endereco' => new EnderecoEntity(
                $dadosPessoa->end_id,
                $dadosPessoa->end_logradouro,
                $dadosPessoa->end_bairro,
                $dadosPessoa->end_numero,
                $dadosPessoa->end_complemento,
                $dadosPessoa->end_cidade,
                $dadosPessoa->end_taxa_pagamento,
                $pessoaEntity
            ),
            'telefone' => new TelefoneEntity(
                $dadosPessoa->tel_id,
                $dadosPessoa->tel_numero,
                $pessoaEntity
            )
        ];
    }

    /**
     * Set the value of pes_nome
     *
     * @return  self
     */
    public function setPes_nome($pes_nome)
    {
        $this->pes_nome = $pes_nome;

        return $this;
    }

    /**
     * Get the value of emp_id
     */
    public function getEmp_id()
    {
        return $this->emp_id;
    }

    /**
     * Set the value of emp_id
     *
     * @return  self
     */
    public function setEmp_id($emp_id)
    {
        $this->emp_id = $emp_id;

        return $this;
    }
}
