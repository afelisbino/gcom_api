<?php

namespace App\Api\v1;

use App\Libraries\Logging;
use App\Models\CaixaModel;
use CodeIgniter\RESTful\ResourceController;

class Sistema extends ResourceController{

    protected $format = 'json';

    private $caixa;
    private $logging;

    public function __construct(){
        $this->caixa = new CaixaModel();
        $this->logging = new Logging();
    }

    public function openCashRegister(int $emp_id){
        $caixa = $this->caixa->getCash(['cxa_status' => "ativo", 'emp_id' => $emp_id]);
        
        if(!empty($caixa)){
            return $this->respond(['status' => false, 'msg' => "Não é possivel abrir o caixa! entra em contato com o desenvolvedor"], 400, "Error");
        }
        else{
            $insert['cxa_status'] = 'ativo';
            $insert['cxa_data_abertura'] = date('Y-m-d H:i:s');
            $insert['emp_id'] = $emp_id;

            if($this->caixa->save($insert)){
                return $this->respondCreated(['status' => true, 'msg' => 'Caixa ativo com sucesso!'], "Sucesso");
            }
            else{
                $this->logging->logSession('caixa', "Erro ao abrir o caixa: " . $this->caixa->errors(), 'error');
                return $this->respond(['status' => false, 'msg' => 'Falha ao realizar a abertura'], 400, "Error");
            }
        }
    }
}