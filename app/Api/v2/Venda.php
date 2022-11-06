<?php

namespace App\Api\v2;

use App\Libraries\Logging;
use App\Libraries\Uuid;
use App\Models\CaixaModel;
use App\Models\EstoqueModel;
use App\Models\PessoaModel;
use App\Models\RegistroVendaModel;
use App\Models\SaidaProdutoModel;
use App\Models\SistemaModel;
use CodeIgniter\Config\Services;
use CodeIgniter\RESTful\ResourceController;

class Venda extends ResourceController
{

    protected $format = 'json';

    private $venda;
    private $caixa;
    private $pessoa;
    private $emp_id;
    private $saida_produto;
    private $sistema;
    private $estoque;

    public function __construct()
    {
        $this->venda = new RegistroVendaModel();
        $this->sistema = new SistemaModel();
        $this->pessoa = new PessoaModel();
        $this->caixa = new CaixaModel();
        $this->estoque =  new EstoqueModel();
        $this->saida_produto = new SaidaProdutoModel();

        $recuperaSistema = $this->sistema->getSistema(Services::request()->getHeaderLine("Access-Token"));

        $this->emp_id = $recuperaSistema->emp_id;

        helper('functions_helpers');
    }

    public function startSale()
    {
        $recuperaCaixa = $this->caixa->getCash(['emp_id' => $this->emp_id], ['ativo']);

        if (empty($recuperaCaixa)) {
            return $this->respond(['status' => false, 'msg' => "Caixa não se encontra aberto, favor realize a abertura!"], 200, "Caixa invalido");
        }

        $verificaVenda = $this->venda->where(['cxa_id' => $recuperaCaixa->cxa_id, 'rgv_fiado' => 0, 'rgv_status' => 'aberto'])->first();

        if (!empty($verificaVenda)) {
            return $this->respond(['status' => false, 'msg' => "Existe uma venda aberta", 'rgv_codigo' => $verificaVenda['rgv_codigo']], 200, "Venda aberto");
        }

        $insertSale['cxa_id'] = $recuperaCaixa->cxa_id;
        $insertSale['rgv_data'] = date('Y-m-d H:i:s');
        $insertSale['rgv_forma_pag'] = 'dinheiro';
        $insertSale['rgv_vlr_total'] = 0.00;
        $insertSale['rgv_status'] = 'aberto';
        $insertSale['rgv_codigo'] = Uuid::v4();

        if (!$this->venda->save($insertSale)) {
            Logging::logSession('sale', "Erro ao salvar nova venda: " . $this->venda->errors() . " - ({$_SERVER['REMOTE_ADDR']})", 'error');

            return $this->respond(['status' => false, 'msg' => "Falha ao criar venda"], 200, "Erro");
        } else {
            Logging::logSession('sale', "Nova venda criada - ({$_SERVER['REMOTE_ADDR']})", 'info');

            return $this->respondCreated(['status' => true, 'rgv_codigo' => $insertSale['rgv_codigo']]);
        }
    }

    public function finishSale()
    {
        $dados = $this->request->getRawInput();

        if (empty($dados['rgv_codigo']) || !isset($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => 'Venda não informada'], 200, "Não informado");
        } else if (!Uuid::is_valid($dados['rgv_codigo'])) {
            return $this->respond(['status' => false, 'msg' => 'Venda invalida, entra em contato com desenvolvedor'], 200, "Venda invalida");
        }

        $recuperaVenda = $this->venda->where(['rgv_codigo' => $dados['rgv_codigo']])->first();

        if (empty($recuperaVenda)) {
            return $this->respond(['status' => false, 'msg' => 'Venda não encontrada, inicie uma nova venda'], 200, "Não encontrado");
        }

        $this->saida_produto = new SaidaProdutoModel();
        $totalCompra = $this->saida_produto->getTotal($recuperaVenda['rgv_id']);

        $updateSale['rgv_vlr_total'] = $totalCompra->total;
        $updateSale['rgv_desconto'] = $dados['rgv_desconto'];
        $updateSale['rgv_id'] = $recuperaVenda['rgv_id'];
        $updateSale['rgv_fiado'] = $dados['rgv_fiado'];
        $updateSale['rgv_status'] = ($dados['rgv_fiado'] != 0) ? 'aberto' : 'finalizado';
        $updateSale['rgv_forma_pag'] = "dinheiro";

        if ($dados['rgv_fiado'] === '1') {

            if (empty($dados['pes_nome'])) {
                return $this->respond(['status' => false, 'msg' => 'Nome do cliente não informado'], 406, "Não informado");
            }

            $cli = $this->pessoa->getPessoa(['pes_nome' => ucfirst($dados['pes_nome']), 'emp_id' => $this->emp_id]);

            if (empty($cli)) {
                if ($this->pessoa->save(['pes_nome' => lcfirst($dados['pes_nome']), 'emp_id' => $this->emp_id])) {
                    Logging::logSession('client', "Cliente cadastrado com sucesso! - ({$_SERVER['REMOTE_ADDR']})", 'info');
                    $updateSale['pes_id'] = $this->pessoa->getInsertID();
                } else {
                    Logging::logSession('client', "Erro ao cadastrar cliente: " . $this->pessoa->errors() . " - ({$_SERVER['REMOTE_ADDR']})", 'error');
                    return $this->respond(['status' => false, 'msg' => "Falha ao cadastrar cliente"], 500, "Erro ao cadastrar cliente");
                }
            } else {
                $updateSale['pes_id'] = $cli->pes_id;
            }
        }

        Logging::logSession('sale', "Informações da venda ({$dados['rgv_codigo']}): \n" . json_encode($updateSale), 'info');

        if (!$this->venda->save($updateSale)) {
            Logging::logSession('sale', "Erro ao finalizar a venda: " . $this->venda->errors() . " - ({$_SERVER['REMOTE_ADDR']})", 'error');
            return $this->respond(['status' => false, 'msg' => "Falha ao finalizar venda"], 500, "Erro ao finalizar venda");
        } 
        else {
            $recuperaSacola = $this->saida_produto->getItemSale($recuperaVenda['rgv_id']);

            foreach ($recuperaSacola as $item) {
                $this->estoque->registerStoreOutput($item['pro_id'], $item['spr_qtd'], "Venda");
            }

            Logging::logSession('sale', "Venda finalizado com sucesso! - ({$_SERVER['REMOTE_ADDR']})", 'info');

            return $this->respondUpdated(['status' => true, 'msg' => "Venda finalizado com sucesso"], 200, "Sucesso");
        }
    }

    public function listSaleSpun()
    {
        $ret = $this->venda->getAllSpunOpen($this->emp_id);

        $resp = array(
            'data' => array(),
            'recordsTotal' => count($ret),
            'recordsFiltered' => count($ret),
        );

        $l = 0;

        if (!empty($ret)) {
            foreach ($ret as $obj) {
                $opc = "<button class='btn btn-success' onclick='pagarCompraFiado({$obj['rgv_id']})' title='Pagar venda'><span class='fas fa-check'></span></button>";
                $opc .= "<button class='btn btn-primary' onclick='visualizarCompra({$obj['rgv_id']})' title='Visualizar a compra'><span class='fas fa-eye'></span></button>";

                $totalComprasCli = $this->venda->getTotalSaleClient($obj['pes_id']);

                $resp['data'][$l][] = $opc;
                $resp['data'][$l][] = ucfirst($obj['pes_nome']);
                $resp['data'][$l][] = getDataBR($obj['rgv_data']);
                $resp['data'][$l][] = numeroMoeda($obj['rgv_vlr_total']);
                $resp['data'][$l][] = ucfirst($obj['rgv_status']);
                $resp['data'][$l][] = numeroMoeda($totalComprasCli->total_compras);

                $l++;
            }
        }

        return $this->respond($resp, 200, 'Sucesso');
    }

    public function payPayments()
    {
        $dados = $this->request->getRawInput();

        $fiado = $this->venda->find($dados['rgv_id']);

        if ($fiado['rgv_status'] === 'aberto') {
            $update['rgv_id'] = $dados['rgv_id'];
            $update['rgv_status'] = 'finalizado';

            if ($this->venda->save($update)) {
                Logging::logSession('sale', "Venda pago com sucesso! - ({$_SERVER['REMOTE_ADDR']})", 'info');
                return $this->respondUpdated(['status' => true, 'msg' => "Venda paga com sucesso"]);
            } else {
                Logging::logSession('sale', "Erro ao finalizar venda fiado {$fiado['rgv_codigo']}: " . $this->venda->errors() . " - ({$_SERVER['REMOTE_ADDR']})", 'error');
                return $this->respond(['status' => false, 'msg' => "Erro ao finalizar venda"], 202, "Ok");
            }
        } else {
            return $this->respond(['status' => false, 'msg' => "Venda já se encontra finalizado"], 202, "Ok");
        }
    }

    public function findDetailSale()
    {

        $dados = $this->request->getGet();

        if (empty($dados['rgv_id'])) {
            return $this->respond(['status' => false, 'msg' => 'Selecione a venda que deseja consultar!'], 200, "Ok");
        }

        $ret = $this->saida_produto->getItemSale($dados['rgv_id']);

        $resp = array(
            'data' => array(),
            'recordsTotal' => count($ret),
            'recordsFiltered' => count($ret),
        );

        $l = 0;

        if (!empty($ret)) {
            foreach ($ret as $obj) {

                $resp['data'][$l][] = ucfirst($obj['pro_nome']);
                $resp['data'][$l][] = $obj['spr_qtd'];
                $resp['data'][$l][] = numeroMoeda($obj['spr_sub_total']);

                $l++;
            }
        }

        return $this->respond($resp, 200, 'Sucesso');
    }
}
