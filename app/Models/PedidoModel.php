<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidoModel extends Model
{
    protected $table      = 'pedido';
    protected $primaryKey = 'ped_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'ped_data',
        'ped_vlr_total',
        'ped_status',
        'pes_id',
        'ped_sequencia_delivery',
        'ped_troco_delivery',
        'ped_tipo_pagamento',
        'emp_id'
    ];

    public function getTotalSalesValue($where)
    {
        $this->select("sum(rgv_vlr_total) as total_venda, count(rgv_id) as qtd_venda");
        $this->join('caixa', 'caixa.cxa_id = pedido.cxa_id', 'left');
        $this->where($where);
        return $this->get()->getRow();
    }

    public function getAllSale($data_inicial = null, $data_final = null, $emp_id)
    {

        $this->join('caixa', 'caixa.cxa_id = pedido.cxa_id', 'left');

        if (!empty($data_inicial) || !empty($data_final)) {
            $this->where("date_format(rgv_data, '%Y-%m-%d') between '" . $data_inicial . "' and '" . $data_final . "'");
        }
        $this->where("caixa.emp_id", $emp_id);
        $this->orderBy('rgv_id', 'DESC');
        return $this->get()->getResultArray();
    }

    public function getAllSpunOpen($emp_id)
    {
        $this->join('caixa', 'caixa.cxa_id = pedido.cxa_id', 'left');
        $this->join('pessoa', 'pessoa.pes_id = pedido.pes_id', 'left');
        $this->where('rgv_fiado', 1);
        $this->where('rgv_status', 'aberto');
        $this->where("caixa.emp_id", $emp_id);
        $this->orderBy('pessoa.pes_id', 'asc');

        return $this->get()->getResultArray();
    }

    public function getTotalSaleClient($pes_id, $emp_id)
    {

        $this->select('sum(rgv_vlr_total) as total_compras');
        $this->join('caixa', 'caixa.cxa_id = pedido.cxa_id', 'left');
        $this->where('pes_id', $pes_id);
        $this->where('rgv_fiado', 1);
        $this->where('rgv_status', 'aberto');
        $this->where("caixa.emp_id", $emp_id);
        $this->groupBy('pes_id');

        return $this->get()->getRow();
    }

    public function getQuantidadeDelivery($emp_id)
    {
        $this->select('count(ped_id) as ped_total_pedido_delivery');
        $this->join('pessoa', 'pessoa.pes_id = pedido.pes_id');
        $this->join('telefone', 'telefone.pes_id = pessoa.pes_id', 'left');

        $this->where('telefone.tel_id is not null');
        $this->where('pedido.emp_id', $emp_id);
        $this->where("date_format(ped_data, '%Y-%m-%d')", date('Y-m-d'));

        return $this->get()->getRow();
    }

    public function getPedidoDeliveryPendente($emp_id)
    {
        $this->join('pessoa', 'pedido.pes_id = pessoa.pes_id');
        $this->join('endereco', 'pessoa.pes_id = endereco.pes_id');
        $this->join('telefone', 'pessoa.pes_id = telefone.pes_id');
        $this->where('ped_status', 'pendente');
        $this->where('end_id is not null');
        $this->where('pedido.emp_id', $emp_id);
        $this->orderBy('ped_data', "ASC");

        return $this->get()->getRow();
    }

    public function getPedidoPendente($emp_id)
    {
        $this->join('pessoa', 'pedido.pes_id = pessoa.pes_id');
        $this->where('ped_status', 'pendente');
        $this->where('ped_sequencia_delivery', null);
        $this->where('pedido.emp_id', $emp_id);
        $this->orderBy('ped_data', "ASC");

        return $this->get()->getRow();
    }
}
