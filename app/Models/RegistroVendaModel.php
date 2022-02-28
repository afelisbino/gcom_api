<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistroVendaModel extends Model
{
    protected $table      = 'registro_venda';
    protected $primaryKey = 'rgv_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'rgv_data',
        'rgv_vlr_total',
        'rgv_desconto',
        'rgv_forma_pag',
        'rgv_status',
        'rgv_fiado',
        'rgv_codigo',
        'pes_id',
        'cxa_id'
    ];

    public function getTotalSalesValue($where){
        $this->selectSum('rgv_vlr_total', 'total_venda');
        $this->selectSum('rgv_desconto', 'total_desconto');
        $this->selectCount('rgv_id', 'qtd_venda');
        $this->where($where);
        return $this->get()->getRow();
    }

    public function getAllSale($emp_id, $data_inicial = null, $data_final = null){
       
        if(!empty($data_inicial) || !empty($data_final)){
            $this->join('caixa', 'caixa.cxa_id = registro_venda.cxa_id', 'left');
            $this->where("date_format(rgv_data, '%Y-%m-%d') between '".$data_inicial."' and '".$data_final."'");
            $this->where('caixa.emp_id', $emp_id);
        }
        else{
            $caixa = new CaixaModel();

            $recuperaUltimoCaixa = $caixa->getCash(['emp_id' => $emp_id]);

            $this->where('registro_venda.cxa_id', $recuperaUltimoCaixa->cxa_id);
        }

        $this->where('rgv_status', 'finalizado');
        $this->orderBy('rgv_data', "DESC");
        
        return $this->get()->getResultArray();
    }

    public function getAllSpunOpen($emp_id){
        $this->join('pessoa', 'pessoa.pes_id = registro_venda.pes_id', 'left');
        $this->join('caixa', 'registro_venda.cxa_id = caixa.cxa_id', 'left');
        $this->where('rgv_fiado', 1);
        $this->where('rgv_status', 'aberto');
        $this->where('caixa.emp_id', $emp_id);
        $this->orderBy('pessoa.pes_id', 'asc');

        return $this->get()->getResultArray();
    }

    public function getTotalSaleClient($pes_id){
        $this->selectSum('rgv_vlr_total', 'total_compras');
        $this->where('pes_id', $pes_id);
        $this->where('rgv_fiado', 1);
        $this->where('rgv_status', 'aberto');
        $this->groupBy('pes_id');

        return $this->get()->getRow();
    }
}