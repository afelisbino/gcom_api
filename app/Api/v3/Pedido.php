<?php

namespace App\Api\v3;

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
    private PessoaEntity $pessoa;
    protected $format = 'json';

    public function __construct()
    {
        helper('functions_helpers');

        $this->sistema = new SistemaModel();
    }

    public function gerarPedidoDelivery()
    {
        $dados = $this->request->getPost();

        if (empty($dados['Token'])) return $this->respond(['status' => false, 'msg' => "Token não informado!"], 406, "Token não informado!");

        $recuperaSistema = $this->sistema->getSistema($dados['Token']);

        if (empty($recuperaSistema)) {
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        if (isset($dados['dadosCliente']['pes_id'])) {

            $this->pessoa = new PessoaEntity($dados['dadosCliente']['pes_id'], null, $recuperaSistema->emp_id);
        } else {

            $this->pessoa = new PessoaEntity(0, $dados['dadosCliente']['pes_nome'], $recuperaSistema->emp_id);

            $this->pessoa = $this->pessoa->novaPessoa($this->pessoa);

            $enderecoEntity = new EnderecoEntity(
                0,
                $dados['dadosCliente']['end_logradouro'],
                $dados['dadosCliente']['end_bairro'],
                $dados['dadosCliente']['end_numero'],
                (!isset($dados['dadosCliente']['end_complemento']) || empty($dados['dadosCliente']['end_complemento'])) ? null : $dados['dadosCliente']['end_complemento'],
                "São Carlos",
                (!empty($dados['dadosCliente']['end_taxa_pagamento']) || isset($dados['dadosCliente']['end_taxa_pagamento'])) ? $dados['dadosCliente']['end_taxa_pagamento'] : 0,
                $this->pessoa
            );

            $enderecoEntity->novoEndereco($enderecoEntity);

            $telefoneEntity = new TelefoneEntity(
                0,
                $dados['dadosCliente']['tel_numero'],
                $this->pessoa
            );

            $telefoneEntity->novoTelefone($telefoneEntity);
        }

        if (isset($dados['dadosVenda'])) {
            $saidaProdutoModel = new SaidaProdutoModel();
            $saidaProdutoPedidoModel = new SaidaProdutoPedidoModel();
            $pedidoEntity = new PedidoEntity(0, null, 0, null, 0, new PessoaEntity(), null);

            $pedidoEntity->setPed_vlr_total($dados['dadosVenda']['totalVenda']);
            $pedidoEntity->setEmp_id($recuperaSistema->emp_id);
            $pedidoEntity->setPed_tipo_pagamento($dados['dadosVenda']['tipoPagamento']);
            $pedidoEntity->setPed_troco_delivery($dados['dadosVenda']['trocoCompra']);
            $pedidoEntity->setPed_sequencia_delivery($pedidoEntity->buscarProximaSequencia($recuperaSistema->emp_id));
            $pedidoEntity->setPessoa($this->pessoa);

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

    public function gerarPedidoLocal()
    {
        $dados = $this->request->getPost();

        if (empty($dados['Token'])) return $this->respond(['status' => false, 'msg' => "Token não informado!"], 406, "Token não informado!");

        $recuperaSistema = $this->sistema->getSistema($dados['Token']);

        if (empty($recuperaSistema)) {
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        if (isset($dados['dadosCliente']['pes_id'])) {

            $this->pessoa = new PessoaEntity($dados['dadosCliente']['pes_id'], null, $recuperaSistema->emp_id);
        } else {

            $this->pessoa = new PessoaEntity(0, $dados['dadosCliente']['pes_nome'], $recuperaSistema->emp_id);

            $this->pessoa = $this->pessoa->novaPessoa($this->pessoa);
        }

        if (isset($dados['dadosVenda'])) {
            $saidaProdutoModel = new SaidaProdutoModel();
            $saidaProdutoPedidoModel = new SaidaProdutoPedidoModel();
            $pedidoEntity = new PedidoEntity(0, null, 0, null, 0, new PessoaEntity(), null);

            $pedidoEntity->setPed_vlr_total($dados['dadosVenda']['totalVenda']);
            $pedidoEntity->setEmp_id($recuperaSistema->emp_id);
            $pedidoEntity->setPessoa($this->pessoa);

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

    public function buscarPedidoPendente()
    {

        $token = $this->request->getGet('Token');

        if (empty($token)) return $this->respond(['status' => false, 'msg' => "Token não informado!"], 200, "Token não informado!");

        $recuperaSistema = $this->sistema->getSistema($token);

        if (empty($recuperaSistema)) {
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        $pedidoEntity = new PedidoEntity(0, null, 0, null, 0, new PessoaEntity());

        $pedidoDelivery = $pedidoEntity->buscarPedidoPendenteDelivery($recuperaSistema->emp_id);
        if ($pedidoDelivery['status']) {
            return $this->respond($pedidoDelivery, 200, "Sucesso");
        }

        $pedidoLocal = $pedidoEntity->buscarPedidoPendenteLocal($recuperaSistema->emp_id);
        if ($pedidoLocal['status']) {
            return $this->respond($pedidoLocal, 200, "Sucesso");
        }

        return $this->respondNoContent("Nenhum pedido");
    }

    public function buscarItensPedido()
    {
        $token = $this->request->getGet('Token');
        $pedidoId = $this->request->getGet('pedidoId');

        if (empty($token)) return $this->respond(['status' => false, 'msg' => "Token não informado!"], 200, "Token não informado!");

        if (empty($pedidoId)) return $this->respond(['status' => false, 'msg' => "Pedido não informado"], 200, "Pedido não informado!");

        $recuperaSistema = $this->sistema->getSistema($token);

        if (empty($recuperaSistema)) {
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        $pedidoEntity = new PedidoEntity(0, null, 0, null, 0, new PessoaEntity());

        $itensPedido = $pedidoEntity->buscarItensPedido($pedidoId);

        return $this->respond($itensPedido, 200, "Sucesso");
    }

    public function atualizarStatusPedido()
    {
        $token = $this->request->getVar('Token');
        $pedidoId = $this->request->getVar('pedidoId');

        if (empty($token)) return $this->respond(['status' => false, 'msg' => "Token não informado!"], 200, "Token não informado!");

        if (empty($pedidoId)) return $this->respond(['status' => false, 'msg' => "Pedido não informado"], 200, "Pedido não informado!");

        $recuperaSistema = $this->sistema->getSistema($token);

        if (empty($recuperaSistema)) {
            return $this->respond(['status' => false, 'msg' => "Empresa não encontrado, entra em contato com o desenvolvedor!"], 202, "Ok");
        }

        $pedidoEntity = new PedidoEntity(0, null, 0, null, 0, new PessoaEntity());

        return $this->respond($pedidoEntity->atualizarStatusPedido($pedidoId), 200, "Sucesso");
    }
}
