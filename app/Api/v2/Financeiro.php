<?php

namespace App\Api\v2;

use App\Libraries\Logging;
use App\Models\CaixaModel;
use App\Models\EmpresaModel;
use App\Models\MovimentacaoCaixaModel;
use App\Models\RegistroVendaModel;
use App\Models\SistemaModel;
use CodeIgniter\Config\Services;
use CodeIgniter\RESTful\ResourceController;

class Financeiro extends ResourceController
{

    protected $format = 'json';

    private $caixa;
    private $venda;
    private $historico_caixa;
    private $emp_id;
    private $sistema;

    public function __construct()
    {
        $this->caixa = new CaixaModel();
        $this->historico_caixa = new MovimentacaoCaixaModel();
        $this->empresa = new EmpresaModel();
        $this->sistema = new SistemaModel();

        $recuperaSistema = $this->sistema->getSistema(Services::request()->getHeaderLine("Access-Token"));

        $this->emp_id = $recuperaSistema->emp_id;

        helper('functions_helpers');
    }

    private function getTotalCash($cxa_id = null)
    {
        $this->venda = new RegistroVendaModel();

        $total_venda = $this->venda->getTotalSalesValue(['cxa_id' => $cxa_id, 'rgv_status' => 'finalizado']);
        $total_entrada = $this->historico_caixa->getTotalInputCash($cxa_id);
        $total_saida = $this->historico_caixa->getTotalOutputCash($cxa_id);

        $ret['total'] = (($total_venda->total_venda + (empty($total_entrada->total_input) ? 0.00 : $total_entrada->total_input)) - (empty($total_saida->total_output) ? 0.00 : $total_saida->total_output));
        $ret['total_venda'] = $total_venda->total_venda;
        $ret['total_entrada'] = empty($total_entrada->total_input) ? 0.00 : $total_entrada->total_input;
        $ret['total_saida'] = empty($total_saida->total_output) ? 0.00 : $total_saida->total_output;

        return $ret;
    }

    public function index()
    {
        $dados = $this->request->getGet();

        if (!empty($dados['cxa_data_inicio']) || !empty($dados['cxa_data_fim'])) {
            $ret = $this->caixa->getAllCash(['emp_id' => $this->emp_id, 'cxa_data_abertura between ' => "'" . $dados['cxa_data_inicio'] . "' and '" . $dados['cxa_data_fim'] . "'"]);
        } else {
            $ret = $this->caixa->getAllCash(['emp_id' => $this->emp_id]);
        }

        $resp = array(
            'data' => array(),
            'recordsTotal' => count($ret),
            'recordsFiltered' => count($ret),
        );

        $l = 0;

        if (!empty($ret)) {
            foreach ($ret as $obj) {

                $resp['data'][$l][] = getDataBR($obj['cxa_data_abertura']);
                $resp['data'][$l][] = getDataBR($obj['cxa_data_fechamento']);
                $resp['data'][$l][] = ucfirst($obj['cxa_status']);

                $movimentacao = $this->getTotalCash($obj['cxa_id']);

                $resp['data'][$l][] = numeroMoeda($movimentacao['total_venda']);
                $resp['data'][$l][] = numeroMoeda($movimentacao['total_entrada']);
                $resp['data'][$l][] = numeroMoeda($movimentacao['total_saida']);
                $resp['data'][$l][] = numeroMoeda($movimentacao['total']);

                $l++;
            }
        }

        return $this->respond($resp, 200, 'Sucesso');
    }

    public function historicCashHandling()
    {
        $ret = $this->historico_caixa->findHistoryCash([
            'caixa.emp_id' => $this->emp_id
        ]);

        $resp = array(
            'data' => array(),
            'recordsTotal' => count($ret),
            'recordsFiltered' => count($ret),
        );

        $l = 0;

        if (!empty($ret)) {
            foreach ($ret as $obj) {
                $resp['data'][$l][] = getDataBR($obj['hcx_data']);
                $resp['data'][$l][] = numeroMoeda($obj['hcx_vlr']);
                $resp['data'][$l][] = ucfirst($obj['hcx_tipo']);
                $resp['data'][$l][] = $obj['hcx_msg'];

                $l++;
            }
        }

        return $this->respond($resp, 200, 'Sucesso');
    }

    public function detailCash()
    {
        $dados = $this->request->getGet();

        if (!empty($dados['cxa_data_inicio']) && !empty($dados['cxa_data_fim'])) {
            $caixa = $this->caixa->where([
                'emp_id' => $this->emp_id,
                "date_format(cxa_data_abertura, '%Y-%m-%d')" => empty($dados['cxa_data_inicio']) ? date('Y-m-d') : $dados['cxa_data_inicio'],
                "date_format(cxa_data_abertura, '%Y-%m-%d')" => empty($dados['cxa_data_fim']) ? date('Y-m-d') : $dados['cxa_data_fim']
            ])->findAll();

            $resp = [];

            foreach ($caixa as $obj) {

                $valores = $this->getTotalCash($obj->cxa_id);

                $resp['total'] += $valores['total'];
                $resp['total_venda'] += $valores['total_venda'];
                $resp['total_entrada'] += $valores['total_entrada'];
                $resp['total_saida'] += $valores['total_saida'];
            }
        } else {
            $caixa = $this->caixa->getCash();

            $resp = $this->getTotalCash($caixa->cxa_id);
        }

        if (!empty($resp)) {
            return $this->respond($resp, 200, 'Sucesso');
        } else {
            return $this->respond(['status' => false, 'msg' => 'Caixa se encontra fechado!']);
        }
    }

    public function open()
    {
        
        $statusCashRegister = $this->caixa->getCash(['emp_id' => $this->emp_id], ['ativo', 'suspenso']);

        if (!empty($statusCashRegister)) {
            return $this->respond(['status' => false, 'msg' => 'Caixa já se encontra ativo!'], 200, "Ok");
        }

        $insert['cxa_status'] = 'ativo';
        $insert['cxa_data_abertura'] = date('Y-m-d H:i:s');
        $insert['emp_id'] = $this->emp_id;

        if ($this->caixa->save($insert)) {
            Logging::logSession('cash', "Caixa aberto - ({$_SERVER['REMOTE_ADDR']})", 'info');
            return $this->respondCreated(['status' => true, 'msg' => 'Caixa ativo com sucesso!']);
        } else {
            Logging::logSession('cash', "Erro ao abrir o caixa: " . $this->caixa->errors() . " - ({$_SERVER['REMOTE_ADDR']})", 'error');
            return $this->respond(['status' => false, 'msg' => 'Falha ao realizar a abertura'], 200, "Ok");
        }
    }

    public function resume()
    {
        $caixa = $this->caixa->getCash(['cxa_status' => 'suspenso', 'emp_id' => $this->emp_id]);

        if (empty($caixa)) {
            return $this->respond(['status' => false, 'msg' => "Não é possivel retornar o caixa ativo! entra em contato com o desenvolvedor"], 400, "Error");
        } 
        else {
            $update['cxa_status'] = 'ativo';
            $update['cxa_id'] = $caixa->cxa_id;

            if ($this->caixa->save($update)) {
                Logging::logSession('cash', "Caixa reaberto - ({$_SERVER['REMOTE_ADDR']})", 'info');
                return $this->respondUpdated(['status' => true, 'msg' => 'Caixa ativo com sucesso!']);
            } 
            else {
                Logging::logSession('cash', "Erro ao abrir o caixa: " . $this->caixa->errors() . " - ({$_SERVER['REMOTE_ADDR']})", 'error');
                return $this->respond(['status' => false, 'msg' => 'Falha ao realizar a abertura'], 200, "Ok");
            }
        }
    }

    public function suspend()
    {
        $caixa = $this->caixa->getCash(['cxa_status' => 'ativo', 'emp_id' => $this->emp_id]);

        if (empty($caixa)) {
            return $this->respond(['status' => false, 'msg' => 'Não possui caixa ativo atualmente'], 200, "Ok");
        }

        $update['cxa_id'] = $caixa->cxa_id;
        $update['cxa_status'] = 'suspenso';

        if ($this->caixa->save($update)) {
            Logging::logSession('cash', "Caixa suspenso - ({$_SERVER['REMOTE_ADDR']})", 'info');
            return $this->respondUpdated(['status' => true, 'msg' => 'Caixa fechado com sucesso!']);
        } else {
            Logging::logSession('cash', "Erro ao suspender o caixa: " . $this->caixa->errors() . " - ({$_SERVER['REMOTE_ADDR']})", 'error');
            return $this->respond(['status' => false, 'msg' => 'Falha ao realizar o fechamento'], 200, "Ok");
        }
    }

    public function close()
    {
        $caixa = $this->caixa->getCash(['emp_id' => $this->emp_id], ['suspenso', 'ativo']);

        if (empty($caixa)) {
            return $this->respond(['status' => false, 'msg' => 'Não possui caixa ativo ou suspenso atualmente'], 200, "Ok");
        }

        $update['cxa_id'] = $caixa->cxa_id;
        $update['cxa_status'] = 'fechado';
        $update['cxa_data_fechamento'] = date('Y-m-d H:i:s');

        if ($this->caixa->save($update)) {
            Logging::logSession('cash', "Caixa fechado - ({$_SERVER['REMOTE_ADDR']})", 'info');
            return $this->respondUpdated(['status' => true, 'msg' => 'Caixa fechado com sucesso!']);
        } else {
            Logging::logSession('cash', "Erro ao fechar o caixa: " . $this->caixa->errors() . " - ({$_SERVER['REMOTE_ADDR']})", 'error');
            return $this->respond(['status' => false, 'msg' => 'Falha ao realizar o fechamento'], 200, "Ok");
        }
    }

    public function statusCaixa()
    {
        $recuperaCaixa = $this->caixa->getCash(['emp_id' => $this->emp_id]);

        $resp = [];

        if (empty($recuperaCaixa)) {
            $resp['cxa_status'] = 'fechado';
            $resp['cxa_data_abertura'] = "--";
            $resp['cxa_data_fechamento'] = "--";    
        }
        else{
            $resp['cxa_status'] = $recuperaCaixa->cxa_status;
            $resp['cxa_data_abertura'] = getDataBR($recuperaCaixa->cxa_data_abertura);
            $resp['cxa_data_fechamento'] = getDataBR($recuperaCaixa->cxa_data_fechamento);
        }

        return $this->respond($resp, 200, "Sucesso");
    }

    public function inputCash()
    {
        $dados = $this->request->getPost();

        if (empty($dados['hcx_vlr']) || !isset($dados['hcx_vlr'])) {
            return $this->respond(['status' => false, 'msg' => "Informe o valor da entrada!"], 202, 'Ok');
        }

        $ret = $this->historico_caixa->setInputCash($dados['hcx_vlr'], $this->emp_id, $dados['hcx_msg']);

        return $this->respondCreated($ret, "Sucesso");
    }

    public function outputCash()
    {
        $dados = $this->request->getPost();

        if (empty($dados['hcx_vlr']) || !isset($dados['hcx_vlr'])) {
            return $this->respond(['status' => false, 'msg' => "Informe o valor da saida!"], 202, 'Ok');
        }

        $ret = $this->historico_caixa->setOutputCash($dados['hcx_vlr'], $this->emp_id, $dados['hcx_msg']);

        return $this->respondCreated($ret, "Sucesso");
    }
}
