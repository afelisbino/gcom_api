<?php

namespace App\Models;

use App\Libraries\Logging;
use CodeIgniter\Model;

class MovimentacaoCaixaModel extends Model{
    
    protected $table = 'movimentacao_caixa';
    protected $primaryKey =  'hcx_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'hcx_data',
        'hcx_vlr',
        'hcx_tipo',
        'hcx_msg',
        'cxa_id',
        'emp_id'
    ];

    private $caixa;
    private $logging;

    public function __construct(){
        $this->caixa = new CaixaModel();
    }

    public function setInputCash($hcx_vlr, $emp_id, $hcx_msg = null){

        $cash = $this->caixa->getCash(['emp_id' => $emp_id], ['ativo', 'suspenso']);

        if(empty($cash)){
           return ['status' => false, 'msg' => 'Caixa se encontra fechado!']; 
        }

        $insert['hcx_data'] = date('Y-m-d H:i:s');
        $insert['hcx_vlr'] = $hcx_vlr;
        $insert['hcx_tipo'] = 'entrada';
        $insert['hcx_msg'] = empty($hcx_msg) ? null : $hcx_msg;
        $insert['cxa_id'] = $cash->cxa_id;
        $insert['emp_id'] = $emp_id;

        if($this->save($insert)){
            Logging::logSession('cash', "Registrado entrada de caixa:  - ({$_SESSION['REMOTE_ADDR']})", 'info');
            return ['status' => true, 'msg' => 'Entrada registrado com sucesso!'];
        }
        else{
            Logging::logSession('cash', 'Falha ao registrar entrada de caixa: ' . $this->errors() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');
            return ['status' => false, 'msg' => 'Falha ao registrar entrada de caixa!'];
        }
    }

    public function setOutputCash($hcx_vlr, $emp_id, $hcx_msg = null){

        $cash = $this->caixa->getCash(['emp_id' => $emp_id], ['ativo', 'suspenso']);

        if(empty($cash)){
           return ['status' => false, 'msg' => 'Caixa se encontra fechado!']; 
        }

        $insert['hcx_data'] = date('Y-m-d H:i:s');
        $insert['hcx_vlr'] = $hcx_vlr;
        $insert['hcx_tipo'] = 'saida';
        $insert['hcx_msg'] = empty($hcx_msg) ? null : $hcx_msg;
        $insert['cxa_id'] = $cash->cxa_id;
        $insert['emp_id'] = $emp_id;

        if($this->save($insert)){
            Logging::logSession('cash', "Registrado saída de caixa:  - ({$_SESSION['REMOTE_ADDR']})", 'info');
            return ['status' => true, 'msg' => 'Saída registrado com sucesso!'];
        }
        else{
            Logging::logSession('cash', 'Falha ao registrar saida de caixa: ' . $this->errors() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');
            return ['status' => false, 'msg' => 'Falha ao registrar saída de caixa!'];
        }
    }

    public function getTotalInputCash($cxa_id, $inicio = null, $fim = null){
        $this->select('sum(hcx_vlr) as total_input');
        $this->where(['cxa_id' => $cxa_id, 'hcx_tipo' => 'entrada']);

        return $this->get()->getRow();
    }

    public function getTotalOutputCash($cxa_id){
        $this->select('sum(hcx_vlr) as total_output');
        $this->where(['cxa_id' => $cxa_id, 'hcx_tipo' => 'saida']);
        
        return $this->get()->getRow();
    }

    public function findHistoryCash($where = array(), $inicio = null, $fim = null){
        $this->join('caixa', 'caixa.cxa_id = movimentacao_caixa.cxa_id', 'left');

        if(empty($inicio) || empty($fim)){
            $this->where("date_format(hcx_data, '%Y-%m-%d')", date('Y-m-d'));
        }
        else{
            $this->where("date_format(hcx_data, '%Y-%m-%d') between '{$inicio}' and '{$fim}'");
        }
        
        $this->where($where);
        $this->orderBy("movimentacao_caixa.hcx_data", 'DESC');

        return $this->get()->getResultArray();
    }
}