<?php

namespace App\Entities;

use App\Models\PedidoModel;
use App\Models\SaidaProdutoPedidoModel;

class PedidoEntity
{
    private $ped_id;
    private $ped_data;
    private $ped_vlr_total;
    private $ped_status;
    private $emp_id;
    private $ped_sequencia_delivery;
    private $ped_troco_delivery;
    private PessoaEntity $pessoa;
    private $ped_tipo_pagamento;

    public function __construct(
        int $ped_id = 0,
        $ped_data = null,
        float $ped_vlr_total = 0,
        $ped_status = null,
        int $emp_id = 0,
        PessoaEntity $pessoaEntity,
        $ped_tipo_pagamento = null
    ) {
        $this->ped_id = $ped_id;
        $this->ped_data = $ped_data;
        $this->ped_vlr_total = $ped_vlr_total;
        $this->ped_status = $ped_status;
        $this->emp_id = $emp_id;
        $this->pessoa = $pessoaEntity;
        $this->ped_tipo_pagamento = $ped_tipo_pagamento;
    }

    /**
     * Get the value of ped_id
     */
    public function getPed_id()
    {
        return $this->ped_id;
    }

    /**
     * Set the value of ped_id
     *
     * @return  self
     */
    public function setPed_id($ped_id)
    {
        $this->ped_id = $ped_id;

        return $this;
    }

    /**
     * Get the value of ped_data
     */
    public function getPed_data()
    {
        return $this->ped_data;
    }

    /**
     * Set the value of ped_data
     *
     * @return  self
     */
    public function setPed_data($ped_data)
    {
        $this->ped_data = $ped_data;

        return $this;
    }

    /**
     * Get the value of ped_vlr_total
     */
    public function getPed_vlr_total()
    {
        return $this->ped_vlr_total;
    }

    /**
     * Set the value of ped_vlr_total
     *
     * @return  self
     */
    public function setPed_vlr_total($ped_vlr_total)
    {
        $this->ped_vlr_total = $ped_vlr_total;

        return $this;
    }

    /**
     * Get the value of ped_status
     */
    public function getPed_status()
    {
        return $this->ped_status;
    }

    /**
     * Set the value of ped_status
     *
     * @return  self
     */
    public function setPed_status($ped_status)
    {
        $this->ped_status = $ped_status;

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

    public function salvarPedido(PedidoEntity $pedidoEntity)
    {
        $pedidoModel = new PedidoModel();

        $dadosPedido = [
            'ped_data' => date('Y-m-d H:i:s'),
            'ped_vlr_total' => $pedidoEntity->getPed_vlr_total(),
            'ped_status' => 'pendente',
            'ped_sequencia_delivery' => $pedidoEntity->getPed_sequencia_delivery(),
            'ped_troco_delivery' => $pedidoEntity->getPed_troco_delivery(),
            'ped_tipo_pagamento' => $pedidoEntity->getPed_tipo_pagamento(),
            'pes_id' => (empty($pedidoEntity->getPessoa()->getPesId()) || $pedidoEntity->getPessoa()->getPesId() === 0) ? null : $pedidoEntity->getPessoa()->getPesId(),
            'emp_id' => $pedidoEntity->getEmp_id()
        ];

        $pedidoModel->save($dadosPedido);

        return $pedidoModel->getInsertID();
    }

    public function buscarProximaSequencia($emp_id): int
    {
        $pedidoModel = new PedidoModel();

        $totalPedidosDelivery = $pedidoModel->getQuantidadeDelivery($emp_id);

        return $totalPedidosDelivery->ped_total_pedido_delivery + 1;
    }

    public function buscarPedidoPendenteDelivery($emp_id)
    {
        helper("functions_helpers");
        $pedidoModel = new PedidoModel();

        $dadosPedidoPendente = $pedidoModel->getPedidoDeliveryPendente($emp_id);

        if (empty($dadosPedidoPendente)) {
            return ['status' => false, 'msg' => "Nenhum pedido encontrado!"];
        }

        return [
            "status" => true,
            "ped_tipo" => "entrega",
            "ped_id" => (int) $dadosPedidoPendente->ped_id,
            "ped_data" => getDataBR($dadosPedidoPendente->ped_data),
            "ped_vlr_total" => floatval($dadosPedidoPendente->ped_vlr_total),
            "ped_delivery_sequencia" => (int) $dadosPedidoPendente->ped_sequencia_delivery,
            "ped_troco_delivery" => floatval($dadosPedidoPendente->ped_troco_delivery),
            "ped_tipo_pagamento" => ucfirst($dadosPedidoPendente->ped_tipo_pagamento),
            "pes_nome" => ucfirst($dadosPedidoPendente->pes_nome),
            "end_logradouro" => $dadosPedidoPendente->end_logradouro,
            "end_bairro" => $dadosPedidoPendente->end_bairro,
            "end_numero" => $dadosPedidoPendente->end_numero,
            "end_complemento" => $dadosPedidoPendente->end_complemento,
            "end_taxa_pagamento" => floatval($dadosPedidoPendente->end_taxa_pagamento),
            "tel_numero" => $dadosPedidoPendente->tel_numero
        ];
    }

    public function buscarPedidoPendenteLocal($emp_id)
    {
        helper("functions_helpers");
        $pedidoModel = new PedidoModel();

        $dadosPedidoPendente = $pedidoModel->getPedidoPendente($emp_id);

        if (empty($dadosPedidoPendente)) {
            return ['status' => false, 'msg' => "Nenhum pedido encontrado!"];
        }

        return [
            "status" => true,
            "ped_tipo" => "retirada",
            "ped_id" => (int) $dadosPedidoPendente->ped_id,
            "ped_data" => getDataBR($dadosPedidoPendente->ped_data),
            "ped_vlr_total" => floatval($dadosPedidoPendente->ped_vlr_total),
            "pes_nome" => ucfirst($dadosPedidoPendente->pes_nome)
        ];
    }

    public function buscarItensPedido($ped_id)
    {
        helper("functions_helpers");
        $saidaProdutoPedido = new SaidaProdutoPedidoModel();

        $dadosItensPedidos = $saidaProdutoPedido->getItensPedido($ped_id);

        if (empty($dadosItensPedidos)) {
            return ['status' => false, 'msg' => "Nenhum item encontrado"];
        }

        $index = 0;

        foreach ($dadosItensPedidos as $item) {
            $ret[$index]['pro_nome'] = $item['pro_nome'];
            $ret[$index]['spr_qtd'] = (int)$item['spr_qtd'];
            $ret[$index]['cat_nome'] = $item['cat_nome'];
            $ret[$index]['spr_sub_total'] = floatval($item['spr_sub_total']);

            $index++;
        }

        return $ret;
    }

    public function atualizarStatusPedido($ped_id)
    {
        $pedidoModel = new PedidoModel();

        if ($pedidoModel->save([
            'ped_id' => $ped_id,
            'ped_status' => 'confirmado'
        ])) {
            return ['status' => true, 'msg' => 'Pedido atualizado com sucesso'];
        } else {
            return ['status' => false, 'msg' => 'Falha ao atualizar pedido'];
        }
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

    /**
     * Get the value of ped_sequencia_delivery
     */
    public function getPed_sequencia_delivery()
    {
        return $this->ped_sequencia_delivery;
    }

    /**
     * Set the value of ped_sequencia_delivery
     *
     * @return  self
     */
    public function setPed_sequencia_delivery($ped_sequencia_delivery)
    {
        $this->ped_sequencia_delivery = $ped_sequencia_delivery;

        return $this;
    }

    /**
     * Get the value of ped_troco_delivery
     */
    public function getPed_troco_delivery()
    {
        return $this->ped_troco_delivery;
    }

    /**
     * Set the value of ped_troco_delivery
     *
     * @return  self
     */
    public function setPed_troco_delivery($ped_troco_delivery)
    {
        $this->ped_troco_delivery = $ped_troco_delivery;

        return $this;
    }

    /**
     * Get the value of ped_tipo_pagamento
     */
    public function getPed_tipo_pagamento()
    {
        return $this->ped_tipo_pagamento;
    }

    /**
     * Set the value of ped_tipo_pagamento
     *
     * @return  self
     */
    public function setPed_tipo_pagamento($ped_tipo_pagamento)
    {
        $this->ped_tipo_pagamento = $ped_tipo_pagamento;

        return $this;
    }
}
