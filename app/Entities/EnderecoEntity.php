<?php

namespace App\Entities;

use App\Models\EnderecoModel;

class EnderecoEntity
{

    private $end_id;
    private $end_Logradouro;
    private $end_bairro;
    private $end_numero;
    private $end_complemento;
    private $end_cidade;
    private $end_taxa_pagamento;
    private PessoaEntity $pessoa;

    public function __construct(
        int $end_id = 0,
        $end_logradouro = null,
        $end_bairro = null,
        $end_numero = null,
        $end_complemento = null,
        $end_cidade = "São Carlos",
        $end_taxa_pagamento = 0,
        PessoaEntity $pessoa
    ) {
        $this->end_id = $end_id;
        $this->end_Logradouro = $end_logradouro;
        $this->end_bairro = $end_bairro;
        $this->end_numero = $end_numero;
        $this->end_complemento = $end_complemento;
        $this->end_cidade = $end_cidade;
        $this->end_taxa_pagamento = $end_taxa_pagamento;
        $this->pessoa = $pessoa;
    }

    /**
     * Get the value of end_id
     */
    public function getEnd_id()
    {
        return $this->end_id;
    }

    /**
     * Set the value of end_id
     *
     * @return  self
     */
    public function setEnd_id($end_id)
    {
        $this->end_id = $end_id;

        return $this;
    }

    /**
     * Get the value of end_Logradouro
     */
    public function getEnd_Logradouro()
    {
        return $this->end_Logradouro;
    }

    /**
     * Set the value of end_Logradouro
     *
     * @return  self
     */
    public function setEnd_Logradouro($end_Logradouro)
    {
        $this->end_Logradouro = $end_Logradouro;

        return $this;
    }

    /**
     * Get the value of end_bairro
     */
    public function getEnd_bairro()
    {
        return $this->end_bairro;
    }

    /**
     * Set the value of end_bairro
     *
     * @return  self
     */
    public function setEnd_bairro($end_bairro)
    {
        $this->end_bairro = $end_bairro;

        return $this;
    }

    /**
     * Get the value of end_numero
     */
    public function getEnd_numero()
    {
        return $this->end_numero;
    }

    /**
     * Set the value of end_numero
     *
     * @return  self
     */
    public function setEnd_numero($end_numero)
    {
        $this->end_numero = $end_numero;

        return $this;
    }

    /**
     * Get the value of end_complemento
     */
    public function getEnd_complemento()
    {
        return $this->end_complemento;
    }

    /**
     * Set the value of end_complemento
     *
     * @return  self
     */
    public function setEnd_complemento($end_complemento)
    {
        $this->end_complemento = $end_complemento;

        return $this;
    }

    /**
     * Get the value of end_cidade
     */
    public function getEnd_cidade()
    {
        return $this->end_cidade;
    }

    /**
     * Set the value of end_cidade
     *
     * @return  self
     */
    public function setEnd_cidade($end_cidade)
    {
        $this->end_cidade = $end_cidade;

        return $this;
    }

    /**
     * Get the value of end_taxa_pagamento
     */
    public function getEnd_taxa_pagamento()
    {
        return $this->end_taxa_pagamento;
    }

    /**
     * Set the value of end_taxa_pagamento
     *
     * @return  self
     */
    public function setEnd_taxa_pagamento($end_taxa_pagamento)
    {
        $this->end_taxa_pagamento = $end_taxa_pagamento;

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

    public function novoEndereco(EnderecoEntity $enderecoEntity){
        $enderecoModel = new EnderecoModel();

        $dadosEndereco = [
            'end_logradouro' => $enderecoEntity->getEnd_Logradouro(),
            'end_bairro' => $enderecoEntity->getEnd_bairro(),
            'end_numero' => $enderecoEntity->getEnd_numero(),
            'end_cidade' => $enderecoEntity->getEnd_cidade(),
            'end_complemento' => $enderecoEntity->getEnd_complemento(),
            'end_taxa_pagamento' => $enderecoEntity->getEnd_taxa_pagamento(),
            'pes_id' => $enderecoEntity->getPessoa()->getPesId()
        ];

        return $enderecoModel->save($dadosEndereco);
    }
}
