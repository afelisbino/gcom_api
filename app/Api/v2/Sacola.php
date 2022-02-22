<?php

namespace App\Api\v2;

use App\Libraries\Logging;
use App\Libraries\Uuid;
use App\Models\EstoqueModel;
use App\Models\RegistroVendaModel;
use App\Models\SaidaProdutoModel;
use App\Models\SaidaProdutoVendaModel;
use CodeIgniter\RESTful\ResourceController;

class Sacola extends ResourceController
{

    protected $format = 'json';

    private $venda;
    private $estoque;
    private $saida_produto;
    private $saida_produto_venda;

    public function __construct()
    {
        $this->venda = new RegistroVendaModel();
        $this->estoque = new EstoqueModel();
        $this->saida_produto = new SaidaProdutoModel();
        $this->saida_produto_venda = new SaidaProdutoVendaModel();

        helper('functions_helpers');
    }

    public function index()
    {
        $dados = $this->request->getGet();

        if (empty($dados['rgv_codigo']) || !isset($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => "Codigo da venda não encontrado ou não informado"], 406);
        } 
        else if (!Uuid::is_valid($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => 'Venda invalida, entra em contato com desenvolvedor'], 500, "Venda invalida");
        }

        $recuperaVenda = $this->venda->where(['rgv_codigo' => $dados['rgv_codigo'], 'rgv_status' => 'aberto'])->first();

        $recuperaItensSacola = $this->saida_produto->getItemSale($recuperaVenda['rgv_id']);

        $resp = array(
            'itens' => array(),
            'total' => 0
        );

        $l = 0;

        foreach ($recuperaItensSacola as $obj) {
            $resp['itens'][$l]['codigo'] = $obj['spr_id'];
            $resp['itens'][$l]['produto'] = strtoupper($obj['pro_nome']);
            $resp['itens'][$l]['quantidade'] = $obj['spr_qtd'];
            $resp['itens'][$l]['subtotal'] = numeroMoeda($obj['spr_sub_total']);

            $resp['total'] += $obj['spr_sub_total'];

            $l++;
        }

        return $this->respond(['status' => true, 'itens' => $resp['itens'], 'total' => numeroMoeda($resp['total'])], 200, "Ok");
    }

    public function getTotalVenda(){
        $dados = $this->request->getGet();

        if (empty($dados['rgv_codigo']) || !isset($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => "Codigo da venda não encontrado ou não informado"], 406);
        } 
        else if (!Uuid::is_valid($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => 'Venda invalida, entra em contato com desenvolvedor'], 406, "Venda invalida");
        }

        $recuperaVenda = $this->venda->where(['rgv_codigo' => $dados['rgv_codigo'], 'rgv_status' => 'aberto'])->first();

        $recuperaTotal = $this->saida_produto->getTotal($recuperaVenda['rgv_id']);

        return $this->respond(['status' => true, 'totalCompra' => $recuperaTotal->total], 200, "Sucesso");
    }

    public function addItem()
    {
        $dados = $this->request->getPost();

        if (empty($dados['rgv_codigo']) || !isset($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => "Codigo da venda não encontrado ou não informado"], 406);
        } 
        elseif (empty($dados['pro_id']) || !isset($dados['pro_id'])) {
            return $this->respond(['status' => false, 'msg' => "Produto não encontrado ou não informado"], 406);
        } 
        else if (!Uuid::is_valid($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => 'Venda invalida, entra em contato com desenvolvedor'], 500, "Venda invalida");
        }

        $recuperaVenda = $this->venda->where(['rgv_codigo' => $dados['rgv_codigo']])->first();

        if (empty($recuperaVenda)) {
            return $this->respond(['status' => 'false', 'msg' => "Venda não encontrada"], 404, "Venda não encontrada");
        }

        $recuperaProduto = $this->estoque->findStorage(['produto.pro_id' => $dados['pro_id']]);
        $recuperaQtdAtual = $this->saida_produto->getQtdProduto($recuperaVenda['rgv_id'], $dados['pro_id']);

        if (empty($recuperaProduto)) {
            return $this->respond(['status' => false, 'msg' => "Produto não encontrado"], 404, "Produto não encontrado");
        } 
        elseif ($recuperaProduto->est_qtd_atual < $dados['spr_qtd'] || (($recuperaQtdAtual->spr_qtd_retirado + $dados['spr_qtd']) > $recuperaProduto->est_qtd_atual)) {
            return $this->respond(['status' => false, 'msg' => "Esse produto não possui a quantidade selecionada em estoque! - {$recuperaProduto->est_qtd_atual} und"], 200, "Quantidade inferior");
        }

        $insertItem['pro_id'] = $recuperaProduto->pro_id;
        $insertItem['spr_qtd'] = $dados['spr_qtd'];
        $insertItem['spr_sub_total'] = ($recuperaProduto->pro_valor_venda * $dados['spr_qtd']);

        if (!$this->saida_produto->save($insertItem)) {
            Logging::logSession('bag', "Item não adicionado a sacola: {$this->saida_produto->errors()} - ({$_SESSION['REMOTE_ADDR']})", 'error');
            return $this->respond(['status' => false, 'msg' => "Item não adicionado a sacola, tente novamente!"], 500, "Erro ao adicionar a sacola");
        } 
        else {
            $insertItemVenda['spr_id'] = $this->saida_produto->getInsertID();
            $insertItemVenda['rgv_id'] = $recuperaVenda['rgv_id'];

            if($this->saida_produto_venda->save($insertItemVenda)){
                Logging::logSession('bag', "Item adicionado com sucesso! - ({$_SESSION['REMOTE_ADDR']})", 'info');

                return $this->respondCreated(['status' => true, 'msg' => 'Item adicionado com sucesso!']);
            }
            else{
                Logging::logSession('bag', "Item não adicionado a sacola: {$this->saida_produto_venda->errors()} - ({$_SESSION['REMOTE_ADDR']})", 'error');

                return $this->respond(['status' => false, 'msg' => "Item não adicionado a sacola, tente novamente!"], 500, "Erro ao adicionar a sacola");
            }
        }
    }

    public function removeItem(){
        $dados = $this->request->getRawInput();

        if (empty($dados['spr_id']) || !isset($dados['spr_id'])) {
            return $this->respond(['status' => false, 'msg' => "Item não encontrado ou não informado!"], 200, "Não encontrado");
        }
        elseif (empty($dados['rgv_codigo']) || !isset($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => "Codigo da venda não encontrado ou não informado"], 200, "Não encontrado");
        } 
        elseif (!Uuid::is_valid($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => 'Venda invalida, entra em contato com desenvolvedor'], 200, "Venda invalida");
        }

        $recuperaItemSacola = $this->saida_produto->find($dados['spr_id']);

        if (empty($recuperaItemSacola)) {
            return $this->respond(['status' => false, 'msg' => "Item já excluido ou inexistente!"], 200, "Não encontrado");
        }

        if($this->saida_produto_venda->removerItemVenda($dados['spr_id'])){
            if (!$this->saida_produto->delete($dados['spr_id'])) {
                Logging::logSession('bag', "Item não removido da sacola: {$this->saida_produto->errors()} - ({$_SESSION['REMOTE_ADDR']})", 'error');

                return $this->respond(['status' => false, 'msg' => "Erro ao excluir item da sacola tente novamente!"], 200, "Erro excluir item");
            } 
            else {
                Logging::logSession('bag', "Item removido da sacola! - ({$_SESSION['REMOTE_ADDR']})", 'info');

                return $this->respondDeleted(['status' => true, 'msg' => "Item excluido com sucesso!"], "Sucesso");
            }
        }
        else{
            Logging::logSession('bag', "Item não removido da sacola: {$this->saida_produto_venda->errors()} - ({$_SESSION['REMOTE_ADDR']})", 'error');

            return $this->respond(['status' => false, 'msg' => "Erro ao excluir item da sacola tente novamente!"], 200, "Erro excluir item");
        } 
    }

    public function changeQuantity()
    {
        $dados = $this->request->getRawInput();

        if (empty($dados['spr_id']) || !isset($dados['spr_id'])) {
            return $this->respond(['status' => false, 'msg' => "Item não encontrado ou não informado!"], 406, "Não encontrado");
        } 
        elseif (empty($dados['rgv_codigo']) || !isset($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => "Codigo da venda não encontrado ou não informado"], 406, "Não encontrado");
        } 
        elseif (!Uuid::is_valid($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => 'Venda invalida, entra em contato com desenvolvedor'], 500, "Venda invalida");
        }

        $recuperaVenda = $this->venda->where(['rgv_codigo' => $dados['rgv_codigo']])->first();

        if (empty($recuperaVenda)) {
            return $this->respond(['status' => 'false', 'msg' => "Venda não encontrada"], 404, "Venda não encontrada");
        }

        $recuperaItem = $this->saida_produto->find($dados['spr_id']);

        if(empty($recuperaItem)){
            return $this->respond(['status' => false, 'msg' => "Item não encontrado"], 404, "Item não encontrado");
        }

        $recuperaProduto = $this->estoque->findStorage(['produto.pro_id' => $recuperaItem['pro_id']]);
        $recuperaQtdAtual = $this->saida_produto->getQtdProduto($recuperaVenda['rgv_id'], $recuperaItem['pro_id']);

        if (empty($recuperaProduto)) {
            return $this->respond(['status' => false, 'msg' => "Produto não encontrado"], 404, "Produto não encontrado");
        } 
        elseif ($recuperaProduto->est_qtd_atual < $dados['spr_qtd'] || (($recuperaQtdAtual->spr_qtd_retirado + $dados['spr_qtd']) > $recuperaProduto->est_qtd_atual)) {
            return $this->respond(['status' => false, 'msg' => "Esse produto não possui a quantidade selecionada em estoque! - {$recuperaProduto->est_qtd_atual} und"], 200, "Quantidade inferior");
        }

        $updateItem['spr_qtd'] = $dados['spr_qtd'];
        $updateItem['spr_id'] = $dados['spr_id'];
        $updateItem['spr_sub_total'] = ($recuperaProduto->pro_valor_venda * $dados['spr_qtd']);

        if (!$this->saida_produto->save($updateItem)) {
            return $this->respond(['status' => false, 'msg' => "Erro ao alterar item da sacola tente novamente!"], 500, "Erro excluir item");
        } else {
            return $this->respondUpdated(['status' => true, 'msg' => "Item alterado com sucesso!"], "Sucesso");
        }
    }
}
