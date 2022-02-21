<?php

namespace App\Models\OldData;

use CodeIgniter\Model;

class CaixaModelV1 extends Model
{

    protected $DBgroup;
    protected $table = 'caixa';
    protected $primaryKey = 'cxa_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'cxa_data_abertura',
        'cxa_data_fechamento',
        'cxa_total_fechamento',
        'cxa_status'
    ];

    public function __construct($banco = 'gcomv1')
    {
        $this->DBGroup = $banco;
    }

    public function getCaixa(){
        $this->where('cxa_status', 'fechado');
        $this->orderBy('cxa_data_abertura', "ASC");

        return $this->get()->getResultArray();
    }
}
