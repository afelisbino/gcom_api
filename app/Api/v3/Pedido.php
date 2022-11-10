<?php

namespace App\Api\v3;

use App\Database\Migrations\Pessoa;
use App\Entities\EnderecoEntity;
use App\Entities\PedidoEntity;
use App\Entities\PessoaEntity;
use App\Entities\TelefoneEntity;
use App\Models\SaidaProdutoModel;
use App\Models\SaidaProdutoPedidoModel;
use App\Models\SistemaModel;
use CodeIgniter\RESTful\ResourceController;

class Pedido extends ResourceController
{

    private $sistema;
    private PessoaEntity $pes_id;
    protected $format = 'json';

    public function __construct()
    {
        helper('functions_helpers');

        $this->sistema = new SistemaModel();
    }

    public function gerarPedido()
    {
        $dados = $this->request->getPost();

        if (empty($dados['Token'])) return $this->respond(['status' => false, 'msg' => "Token não informado!"], 406, "Token não informado!");

        $recuperaSistema = $this->sistema->getSistema($dados['Token']);

        if (empty($recuperaSistema)) {
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        $pessoaEntity = null;
        $isDelivery = false;

        if (isset($dados['nomePessoa']['pes_nome'])) {
            if (empty($dados['nomePessoa']['pes_nome'])) return $this->respond(['status' => false, 'msg' => "Nome da pessoa não informado!"], 406, "Nome não informado!");

            $pessoaEntity = new PessoaEntity(0, $dados['nomePessoa']['pes_nome'], $recuperaSistema->emp_id);

            $this->pes_id = $pessoaEntity->novaPessoa($pessoaEntity);
        }

        if (isset($dados['dadosCliente'])) {

            if (isset($dados['dadosCliente']['pes_id']) && !empty($dados['dadosCliente']['pes_id'])) {

                $this->pes_id = new PessoaEntity($dados['dadosCliente']['pes_id'], null, $recuperaSistema->emp_id);
                $isDelivery = true;
            } else if (!empty($dados['dadosCliente']['end_logradouro'])) {

                if (empty($dados['dadosCliente']['end_bairro'])) return $this->respond(['status' => false, 'msg' => "Bairro não informado!"], 406, "Bairro não informado!");
                if (empty($dados['dadosCliente']['end_numero'])) return $this->respond(['status' => false, 'msg' => "Numero não informado!"], 406, "Numero não informado!");

                $isDelivery = true;

                $enderecoEntity = new EnderecoEntity(
                    0,
                    $dados['dadosCliente']['end_logradouro'],
                    $dados['dadosCliente']['end_bairro'],
                    $dados['dadosCliente']['end_numero'],
                    (!isset($dados['dadosCliente']['end_complemento']) || empty($dados['dadosCliente']['end_complemento'])) ? null : $dados['dadosCliente']['end_complemento'],
                    "São Carlos",
                    (!empty($dados['dadosCliente']['end_taxa_pagamento']) || isset($dados['dadosCliente']['end_taxa_pagamento'])) ? $dados['dadosCliente']['end_taxa_pagamento'] : 0,
                    $this->pes_id
                );

                $enderecoEntity->novoEndereco($enderecoEntity);

                if (empty($dados['dadosCliente']['tel_numero'])) return $this->respond(['status' => false, 'msg' => "Telefone não informado!"], 406, "Telefone não informado!");

                $telefoneEntity = new TelefoneEntity(
                    0,
                    $dados['dadosCliente']['tel_numero'],
                    $this->pes_id
                );

                $telefoneEntity->novoTelefone($telefoneEntity);
            }
        }

        if (isset($dados['dadosVenda'])) {
            $saidaProdutoModel = new SaidaProdutoModel();
            $saidaProdutoPedidoModel = new SaidaProdutoPedidoModel();
            $pedidoEntity = new PedidoEntity(0, null, 0, null, 0, new PessoaEntity());

            $pedidoEntity->setPed_vlr_total($dados['dadosVenda']['totalVenda']);
            $pedidoEntity->setEmp_id($recuperaSistema->emp_id);

            if ($isDelivery) {
                $pedidoEntity->setPed_troco_delivery($dados['dadosVenda']['trocoCompra']);
                $pedidoEntity->setPed_sequencia_delivery($pedidoEntity->buscarProximaSequencia($recuperaSistema->emp_id));
            }

            if ($this->pes_id->getPesId() != 0) {
                $pedidoEntity->setPessoa($this->pes_id);
            }

            $ped_id = $pedidoEntity->salvarPedido($pedidoEntity);

            foreach ($dados['dadosVenda']['itens'] as $itens) {
                if ($saidaProdutoModel->save($itens)) {
                    $saidaProdutoPedidoModel->save(['spr_id' => $saidaProdutoModel->getInsertID(), 'ped_id' => $ped_id]);
                }
            }

            return $this->respond(['status' => true, 'msg' => "Pedidos gerado com sucesso!"], 200, "Sucesso");
        } else {
            return $this->respondNoContent("Não informado nenhum tipo de item no pedido");
        }
    }
}
