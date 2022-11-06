<?php

namespace App\Api\v3;

use App\Entities\EnderecoEntity;
use App\Entities\PessoaEntity;
use App\Entities\TelefoneEntity;
use App\Models\SistemaModel;
use CodeIgniter\RESTful\ResourceController;

class Cliente extends ResourceController
{

    private $pessoaEntity;
    private $sistema;
    protected $format = 'json';

    public function __construct()
    {
        helper('functions_helpers');

        $this->sistema = new SistemaModel();
    }

    public function salvarPessoa()
    {
        $dados = $this->request->getPost();

        if (empty($dados['Token'])) return $this->respond(['status' => false, 'msg' => "Token não informado!"], 406, "Token não informado!");

        $recuperaSistema = $this->sistema->getSistema($dados['Token']);

        if (empty($recuperaSistema)) {
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        if (empty($dados['pes_nome'])) return $this->respond(['status' => false, 'msg' => "Nome da pessoa não informado!"], 406, "Nome não informado!");
        if (empty($dados['end_logradouro'])) return $this->respond(['status' => false, 'msg' => "Endereço não informado!"], 406, "Endereço não informado!");
        if (empty($dados['end_bairro'])) return $this->respond(['status' => false, 'msg' => "Bairro não informado!"], 406, "Bairro não informado!");
        if (empty($dados['end_numero'])) return $this->respond(['status' => false, 'msg' => "Numero não informado!"], 406, "Numero não informado!");

        $this->pessoaEntity = new PessoaEntity(0, $dados['pes_nome'], $recuperaSistema->emp_id);

        $idPessoa = $this->pessoaEntity->novaPessoa($this->pessoaEntity);

        $enderecoEntity = new EnderecoEntity(
            0,
            $dados['end_logradouro'],
            $dados['end_bairro'],
            $dados['end_numero'],
            $dados['end_complemento'],
            "São Carlos",
            (empty($dados['end_taxa_pagamento'])) ? $dados['end_taxa_pagamento'] : 0,
            $idPessoa
        );

        $enderecoEntity->novoEndereco($enderecoEntity);

        $telefoneEntity = new TelefoneEntity(
            0,
            $dados['tel_numero'],
            $idPessoa
        );

        $telefoneEntity->novoTelefone($telefoneEntity);

        return $this->respondCreated(['status' => true, 'msg' => 'Cliente criado com sucesso!'], "Sucesso");
    }

    public function buscarPessoa()
    {
        $dados = $this->request->getGet();

        if (empty($dados['Token'])) return $this->respond(['status' => false, 'msg' => "Token não informado!"], 406, "Token não informado!");

        $recuperaSistema = $this->sistema->getSistema($dados['Token']);

        if (empty($recuperaSistema)) {
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        $this->pessoaEntity = new PessoaEntity(0, $dados['pes_nome'], $recuperaSistema->emp_id);

        $dadosPessoa = $this->pessoaEntity->buscarDadosPessoa($dados['tel_numero'], $recuperaSistema->emp_id);

        if (empty($dadosPessoa)) {
            return $this->respondNoContent("Nenhum cliente encontrado");
        }

        return $this->respond([
            'pes_id' => $dadosPessoa['endereco']->getPessoa()->getPesId(),
            'pes_nome' => $dadosPessoa['endereco']->getPessoa()->getPesNome(),
            'end_logradouro' => $dadosPessoa['endereco']->getEnd_Logradouro(),
            'end_bairro' => $dadosPessoa['endereco']->getEnd_bairro(),
            'end_numero' => $dadosPessoa['endereco']->getEnd_numero(),
            'end_complemento' => $dadosPessoa['endereco']->getEnd_complemento(),
            'end_taxa_pagamento' => $dadosPessoa['endereco']->getEnd_taxa_pagamento(),
            'tel_numero' => $dadosPessoa['telefone']->getTel_numero()
        ], 200, "Sucesso");
    }
}
