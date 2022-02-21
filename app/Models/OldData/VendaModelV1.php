<?php

namespace App\Models\OldData;

use CodeIgniter\Model;

class VendaModelV1 extends Model
{
    protected $DBgroup;
    protected $table      = 'registro_venda';
    protected $primaryKey = 'rgv_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'rgv_data',
        'rgv_vlr_total',
        'rgv_forma_pag',
        'rgv_status',
        'rgv_fiado',
        'cli_id',
        'cxa_id'
    ];

    public function __construct($banco = 'gcomv1')
    {
        $this->DBGroup = $banco;
    }

    public function getVendas($cxa_id)
    {
        $this->join('cliente', 'cliente.cli_id = registro_venda.cli_id', "left");
        $this->where('cxa_id', $cxa_id);

        return $this->get()->getResultArray();
    }

    public function getTotalVenda($cxa_id)
    {
        $this->selectSum('rgv_vlr_total', 'total');
        $this->where('registro_venda.cxa_id', $cxa_id);

        return $this->get()->getRow();
    }
}
