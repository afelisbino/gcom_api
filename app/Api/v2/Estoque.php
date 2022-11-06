<?php

namespace App\Api\v2;

use App\Models\EstoqueModel;
use App\Models\HistoricoSaidaProdutoModel;
use App\Models\SistemaModel;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;

class Estoque extends ResourceController{

    private $estoque;
    private $sistema;
    private $historico_saida_produto;
    private $emp_id;

    protected $format = 'json';

    public function __construct(){
        helper('functions_helpers');

        $this->estoque = new EstoqueModel();
        $this->sistema = new SistemaModel();

        $recuperaSistema = $this->sistema->getSistema(Services::request()->getHeaderLine("Access-Token"));

        $this->emp_id = $recuperaSistema->emp_id;
    }

    public function listStoreHistory(){

        $this->historico_saida_produto = new HistoricoSaidaProdutoModel();

        $dados = $this->request->getGet();

        if(isset($dados['hsp_tipo']) && $dados['hsp_tipo'] !== 'todos'){
            $ret = $this->historico_saida_produto->findHistory(['hsp_tipo' => $dados['hsp_tipo'], 'produto.emp_id' => $this->emp_id]);
        }
        else{
            $ret = $this->historico_saida_produto->findHistory(['produto.emp_id' => $this->emp_id]);
        }

        $resp = array(
            'data' => array(),
            'recordsTotal' => count($ret),
            'recordsFiltered' => count($ret),
        );

        $l = 0;

        if(!empty($ret)){
            foreach($ret as $obj){
                
                $resp['data'][$l][] = getDataBR($obj['hsp_data']);
                $resp['data'][$l][] = ucfirst($obj['pro_nome']);
                $resp['data'][$l][] = $obj['hsp_msg'];
                $resp['data'][$l][] = $obj['hsp_qtd_antigo'];
                $resp['data'][$l][] = $obj['hsp_qtd_registro'];
                $resp['data'][$l][] = $obj['hsp_qtd_atual'];
                $resp['data'][$l][] = ucfirst($obj['hsp_origem_registro']);
                $resp['data'][$l][] = ucfirst($obj['hsp_tipo']);
    
                $l++;
            }   
        }

        return $this->respond($resp, 200, "Sucesso");
    }

    public function listMinimumStock(){
        $ret = $this->estoque->getMinimumStore($this->emp_id);

        return $this->respond($ret, 200, "Sucesso");
    }

    public function listAllProduct(){
        $ret = $this->estoque->findAllStorage(['produto.emp_id' => $this->emp_id, 'est_qtd_atual >' => 0, 'pro_disponivel' => 1]);

        return $this->respond($ret, 200, "Ok");
    }

    public function searchProductCodBarra(){
        $dados = $this->request->getGet();

        if(!isset($dados['barcode']) || empty($dados['barcode'])){
            return $this->respond(['msg' => 'Produto não informado', 'status' => false], 406, "Não informado");
        }
        else{
            $ret = $this->estoque->findStorage(['produto.pro_codigo' => $dados['barcode'], 'produto.emp_id' => $this->emp_id]);

            if(empty($ret)){
                return $this->respond(['msg' => 'Produto não encontrado', 'status' => false], 404, "Não encontrado");
            }
            else{
                if($ret->pro_disponivel == 1){
                    return $this->respond($ret, 200, "Ok");
                }
                else{
                    return $this->respond(['msg' => 'Produto não está disponível, necessário selecionar a opção "disponível" no dashboard!', 'status' => false], 404, "Não encontrado");
                }                
            }
        }
    }
}