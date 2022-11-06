<?php

namespace App\Api\v1;

use App\Libraries\Logging;
use App\Models\EmpresaModel;
use App\Models\EstoqueModel;
use App\Models\HistoricoSaidaProdutoModel;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;

class Estoque extends ResourceController
{

    private $estoque;
    private $historico_saida_produto;
    private $empresa;
    private $session;
    private $emp_id;

    protected $format = 'json';

    public function __construct()
    {
        helper('functions_helpers');

        $this->estoque = new EstoqueModel();
        $this->session = Services::session();
        $this->empresa = new EmpresaModel();

        $isCompany = $this->empresa->getCompany(['emp_key' => $this->session->get('token_company'), 'emp_ativo' => 1]);

        if (empty($isCompany)) {
            Logging::logSession('stock', "Empresa não ativa {$isCompany->emp_nome}. ({$_SERVER['REMOTE_ADDR']})", "error");

            return $this->respond(['status' => false, 'msg' => 'Empresa não ativa, entre em contato com o desenvolvedor!'], 400, 'Error');
        }

        $this->emp_id = $isCompany->emp_id;
    }

    public function index(){
        $filtro = $this->request->getGet();

        if (!empty($filtro['cat_id'])) {
            $where['produto.cat_id'] = $filtro['cat_id'];
        }

        if (!empty($filtro['frn_id'])) {
            $where['produto.frn_id'] = $filtro['frn_id'];
        }

        if(!empty($filtro['pro_codigo'])){
            $where['produto.pro_codigo'] = $filtro['pro_codigo'];
        }
        
        $where['produto.emp_id'] = $this->emp_id;

        $ret = $this->estoque->findAllStorage($where);

        $resp = array(
            'data' => array(),
            'recordsTotal' => count($ret),
            'recordsFiltered' => count($ret),
        );

        $l = 0;

        if(!empty($ret)){
            foreach($ret as $obj){
                $opc = "<button class='btn btn-primary' onclick='editaEstoque({$obj['pro_id']})' title='Editar estoque'><span class='fas fa-pen'></span></button>";
                $opc .= $obj['pro_disponivel'] == 1 ? "<button class='btn btn-danger' onclick='pausarProduto({$obj['pro_id']})' title='Retirar  produto'><span class='fas fa-power-off text-white'></span></button>" : "<button class='btn btn-success' onclick='retornarProduto({$obj['pro_id']})' title='Disponibilizar Produto'><span class='fas fa-power-off'></span></button>";
              
                $resp['data'][$l][] = $opc;
                $resp['data'][$l][] = $obj['pro_codigo'];
                $resp['data'][$l][] = ucfirst($obj['pro_nome']);
                $resp['data'][$l][] = ucfirst($obj['cat_nome']);
                $resp['data'][$l][] = ucfirst($obj['frn_nome']);
                $resp['data'][$l][] = $obj['est_qtd_atual'];
                $resp['data'][$l][] = $obj['est_qtd_minimo'];

                $l++;
            }
        }

        return $this->respond($resp, 200, "Sucesso");
    }

    public function searchStore()
    {
        $dados = $this->request->getGet();

        if (!isset($dados['pro_id']) || empty($dados['pro_id'])) {
            return $this->respond(['msg' => 'Informe o produto', 'status' => false], 200, 'Ok');
        } else {
            $ret = $this->estoque->findStorage(['produto.pro_id' => $dados['pro_id']]);

            if (empty($ret)) {
                return $this->respond(['msg' => 'Produto sem estoque criado', 'status' => false], 200, 'Ok');
            } else {
                return $this->respond($ret, 200, 'Sucesso');
            }
        }
    }

    public function newStore()
    {
        $dados = $this->request->getPost();

        if (!isset($dados['pro_id']) || empty($dados['pro_id'])) {
            return $this->respond(['msg' => 'Informe o produto', 'status' => false], 200, 'Ok');
        } else if (!isset($dados['est_qtd_atual']) || empty($dados['est_qtd_atual'])) {
            return $this->respond(['msg' => 'Informe a quantidade do produto atualmente', 'status' => false], 200, 'Ok');
        } else if (!isset($dados['est_qtd_minimo']) || empty($dados['est_qtd_minimo'])) {
            return $this->respond(['msg' => 'Informe a quantidade minima do produto', 'status' => false], 200, 'Ok');
        } else {
            $verify = $this->estoque->findStorage(['pro_id' => $dados['pro_id'], 'emp_id' => $this->emp_id]);

            if (!empty($verify)) {
                return $this->respond(['msg' => 'Produto já possui estoque ativo', 'status' => false]);
            } else {
                if ($this->estoque->save($dados)) {
                    Logging::logSession('stock', "Estoque criado com sucesso: - ({$_SERVER['REMOTE_ADDR']})", 'info');
                    return $this->respondCreated(['status' => true, 'msg' => 'Estoque criado com sucesso'], 'Sucesso');
                } else {
                    Logging::logSession('stock', "Erro ao criar o estoque: " . $this->estoque->errors() . " - ({$_SERVER['REMOTE_ADDR']})", 'error');
                    return $this->respond(['msg' => "Erro ao criar estoque desse produto, tente novamente", 'status' => false], 200, 'Ok');
                }
            }
        }
    }

    public function outputProduct()
    {
        $dados = $this->request->getRawInput();

        if (!isset($dados['pro_id']) || empty($dados['pro_id'])) {
            return $this->respond(['msg' => 'Informe o produto', 'status' => false], 200, 'Ok');
        } else if (!isset($dados['est_qtd_saida']) || empty($dados['est_qtd_saida'])) {
            return $this->respond(['msg' => 'Informe a quantidade de saida', 'status' => false], 200, 'Ok');
        } else if (!isset($dados['hsp_origem']) || empty($dados['hsp_origem'])) {
            return $this->respond(['msg' => "Origem da movimentação não informado", 'status' => false], 200, 'Ok');
        } else {
            $verify = $this->estoque->findStorage(['estoque.pro_id' => $dados['pro_id']]);

            if ($verify->est_qtd_atual >= $dados['est_qtd_saida']) {

                return $this->respondUpdated($this->estoque->registerStoreOutput($dados['pro_id'], $dados['est_qtd_saida'], $dados['hsp_origem'], $dados['hsp_msg']));
            } else {

                return $this->respond(['status' => false, 'msg' => 'Não foi possivel registrar saida do estoque'], 200, 'Ok');
            }
        }
    }

    public function inputProduct()
    {
        $dados = $this->request->getRawInput();

        if (!isset($dados['pro_id']) || empty($dados['pro_id'])) {
            return $this->respond(['msg' => 'Informe o produto', 'status' => false], 200, 'Ok');
        } else if (!isset($dados['est_qtd_entrada']) || empty($dados['est_qtd_entrada'])) {
            return $this->respond(['msg' => 'Informe a quantidade de entrada', 'status' => false], 200, 'Ok');
        } else if (!isset($dados['hsp_origem']) || empty($dados['hsp_origem'])) {
            return $this->respond(['msg' => "Origem da movimentação não informado", 'status' => false], 200, 'Ok');
        } else {
            return $this->respondUpdated($this->estoque->registerStoreInput($dados['pro_id'], $dados['est_qtd_entrada'], $dados['hsp_origem']));
        }
    }

    public function listStoreHistory()
    {

        $this->historico_saida_produto = new HistoricoSaidaProdutoModel();

        $dados = $this->request->getGet();

        $where['produto.emp_id'] = $this->emp_id;

        if (!empty($dados['cat_id'])) {
            $where['produto.cat_id'] = $dados['cat_id'];
        }

        if (!empty($dados['frn_id'])) {
            $where['produto.frn_id'] = $dados['frn_id'];
        }

        if(!empty($filtro['pro_codigo'])){
            $where['produto.pro_codigo'] = $dados['pro_codigo'];
        }
        
        $ret = $this->historico_saida_produto->findHistory($where);

        $resp = array(
            'data' => array(),
            'recordsTotal' => count($ret),
            'recordsFiltered' => count($ret),
        );

        $l = 0;

        foreach ($ret as $obj) {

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

        return $this->respond($resp, 200, "Sucesso");
    }

    public function listMinimumStock()
    {
        $ret = $this->estoque->getMinimumStore($this->emp_id);

        if (!empty($ret)) {
            return $this->respond($ret, 200, "Sucesso");
        } else {
            return $this->respond(['status' => false, 'msg' => "Nenhum produto abaixo do estoque minimo"]);
        }
    }
}
