<?php

namespace App\Controllers;

use App\Models\RegistroVendaModel;
use App\Models\SaidaProdutoModel;
use CodeIgniter\RESTful\ResourceController;

class CorrectionSaleTotalController extends ResourceController{
    
    private $registroVenda;
    private $saidaProdutoVenda;

    public function index($data = null, $emp_id = null){

        if(empty($data)){
            return $this->respond(['status' => false, 'msg' => "Data não informado"], 200, "Error");
        }
        else if(empty($emp_id)){
            return $this->respond(['status' => false, 'msg' => "Empresa não informado"], 200, "Error");
        }

        $this->registroVenda = new RegistroVendaModel();

        $recuperaVenda = $this->registroVenda->getAllSale($emp_id, $data, $data);

        if(empty($recuperaVenda)){
            $this->respond(['status' => false, 'msg' => "Nenhuma venda encontrada nessa data"], 200, "Error");
        }
        else{
            $this->saidaProdutoVenda = new SaidaProdutoModel();

            foreach($recuperaVenda as $venda){

                $recuperaTotalItens = $this->saidaProdutoVenda->getTotal($venda['rgv_id']);

                if($venda['rgv_vlr_total'] != $recuperaTotalItens->total){

                    $updateVenda['rgv_vlr_total'] = $recuperaTotalItens->total;
                    $updateVenda['rgv_id'] = $venda['rgv_id'];

                    if($this->registroVenda->save($updateVenda)){
                        echo "Venda {$venda['rgv_id']} teve atualização de valores de {$venda['rgv_vlr_total']} para {$recuperaTotalItens->total}".PHP_EOL;
                    }
                    else{
                        echo "Erro ao atualizar a venda {$venda['rgv_id']}: {$this->registroVenda->errors()}".PHP_EOL;
                    }
                }
                else{
                    echo "Venda {$venda['rgv_id']} está com os valores de venda correto".PHP_EOL;
                }
            }
        }
    }
}