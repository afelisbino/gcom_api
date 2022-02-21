<?php

namespace App\Controllers;

use App\Models\CaixaModel as ModelsCaixaModel;
use App\Models\OldData\CaixaModelV1;
use App\Models\OldData\SaidaProdutoModelV1;
use App\Models\OldData\VendaModelV1;
use App\Models\PessoaModel;
use App\Models\ProdutoModel;
use App\Models\RegistroVendaModel;
use App\Models\SaidaProdutoModel as ModelsSaidaProdutoModel;
use App\Models\SaidaProdutoVendaModel;
use CodeIgniter\RESTful\ResourceController;

class MigrationDataController extends ResourceController{
    
    private $caixaOld;
    private $vendaOld;
    private $itensVendaOld;

    private $produtoAtual;
    private $registroVendaAtual;
    private $saidaProdutoAtual;
    private $pessoaAtual;
    private $saidaProdutoVendaAtual;
    private $caixaAtual;

    public function __construct(){
        $this->caixaOld = new CaixaModelV1();
        $this->vendaOld = new VendaModelV1();
        $this->itensVendaOld = new SaidaProdutoModelV1();
        
        $this->produtoAtual =  new ProdutoModel();
        $this->pessoaAtual = new PessoaModel();
        $this->saidaProdutoVendaAtual = new SaidaProdutoVendaModel();
        $this->saidaProdutoAtual = new ModelsSaidaProdutoModel();
        $this->registroVendaAtual = new RegistroVendaModel();
        $this->caixaAtual = new ModelsCaixaModel();

        helper('functions_helpers');
    }

    public function importCaixa($emp_id = 1){

        $dadosImported = [];

        $recuperaCaixasFechados = $this->caixaOld->getCaixa();

        foreach($recuperaCaixasFechados as $objCaixa){
            
            $cxa_id_atual = null;
            
            $verificaCaixaExistente = $this->caixaAtual->where(['cxa_data_abertura' => $objCaixa['cxa_data_abertura'], 'emp_id' => $emp_id])->first();

            if(empty($verificaCaixaExistente)){
                $dadosImported['caixa']['cxa_data_abertura'] = $objCaixa['cxa_data_abertura'];
                $dadosImported['caixa']['cxa_data_fechamento'] = $objCaixa['cxa_data_fechamento'];
                $dadosImported['caixa']['cxa_status'] = $objCaixa['cxa_status'];
                $dadosImported['caixa']['emp_id'] = $emp_id;

                $this->caixaAtual->save($dadosImported['caixa']);

                $cxa_id_atual = $this->caixaAtual->getInsertID();

                $this->importSale($objCaixa['cxa_id'], $cxa_id_atual, $emp_id);

                echo"Importação caixa {$objCaixa['cxa_id']} feita com sucesso!".PHP_EOL;
                echo"------------------------------".PHP_EOL;
            }
            else{

                $this->importSale($objCaixa['cxa_id'], $verificaCaixaExistente['cxa_id'], $emp_id);

                echo"Caixa {$objCaixa['cxa_id']} ja importado {$verificaCaixaExistente['cxa_id']}".PHP_EOL;
                echo"------------------------------".PHP_EOL;
            }
        }
    }

    private function importSale($cxa_id_antigo, $cxa_id_novo, $emp_id){

        $dadosImported = [];
        $recuperaVendasCaixa = $this->vendaOld->getVendas($cxa_id_antigo);

        foreach($recuperaVendasCaixa as $objVendas){

            print_r($objVendas);

            $verificaVendaExistente = $this->registroVendaAtual->where(['rgv_data' => $objVendas['rgv_data'], 'cxa_id' => $cxa_id_novo])->first();

            if(empty($verificaVendaExistente)){
                $dadosImported['vendas']['rgv_data'] = $objVendas['rgv_data'];
                $dadosImported['vendas']['rgv_vlr_total'] = $objVendas['rgv_vlr_total'];
                $dadosImported['vendas']['rgv_forma_pag'] = $objVendas['rgv_forma_pag'];
                $dadosImported['vendas']['rgv_status'] = $objVendas['rgv_status'];
                $dadosImported['vendas']['rgv_fiado'] = $objVendas['rgv_fiado'];
                $dadosImported['vendas']['cxa_id'] = $cxa_id_novo;

                if(!empty($objVendas['cli_id'])){
                    $dadosImported['pessoa']['pes_nome'] = $objVendas['cli_nome'];
                    $dadosImported['pessoa']['emp_id'] = $emp_id;

                    $recuperaPessoaAtual = $this->pessoaAtual->where(['pes_nome' => $objVendas['cli_nome'], 'emp_id' => $emp_id])->first();

                    if(!empty($recuperaPessoaAtual)){

                        $dadosImported['vendas']['pes_id'] = $recuperaPessoaAtual['pes_id'];
                    }
                    else{
                        $this->pessoaAtual->save($dadosImported['pessoa']);

                        $dadosImported['vendas']['pes_id'] = $this->pessoaAtual->getInsertID();
                    }
                }
                else{
                    $dadosImported['vendas']['pes_id'] = null;
                }

                $this->registroVendaAtual->save($dadosImported['vendas']);

                $rgv_id_atual = $this->registroVendaAtual->getInsertID();

                $this->importItensSale($objVendas['rgv_id'], $rgv_id_atual, $emp_id);

                echo "VENDA {$objVendas['rgv_id']} IMPORTADA COM SUCESSO".PHP_EOL;
                echo "------------------------------".PHP_EOL;
            }
            else{
                echo "Venda {$objVendas['rgv_data']} já existe no caixa {$cxa_id_novo}".PHP_EOL;
                echo "------------------------------".PHP_EOL;
            }
        }
    }

    private function importItensSale($rgv_id_antigo, $rgv_id_novo, $emp_id){
        $recuperaItensVenda = $this->itensVendaOld->getItens($rgv_id_antigo);

        foreach ($recuperaItensVenda as $objItens){

            $where['produto.emp_id'] = $emp_id;

            if(!empty($objItens['pro_codigo'])){
                $where['pro_codigo'] = $objItens['pro_codigo'];
            }
            else{
                $where['pro_nome'] = $objItens['pro_nome'];
            }

            $recuperaProdutoAtual = $this->produtoAtual->findProduct($where);
            
            if(!empty($recuperaProdutoAtual)){
                $dadosImported['itens']['spr_qtd'] = $objItens['spr_qtd'];
                $dadosImported['itens']['spr_sub_total'] = $objItens['spr_sub_total'];
                $dadosImported['itens']['pro_id'] = $recuperaProdutoAtual->pro_id;

                if($this->saidaProdutoAtual->save($dadosImported['itens'])){
                    $dadosImported['itens_venda']['spr_id'] = $this->saidaProdutoAtual->getInsertID();
                    $dadosImported['itens_venda']['rgv_id'] = $rgv_id_novo;
    
                    $this->saidaProdutoVendaAtual->save($dadosImported['itens_venda']);

                    echo "IMPORTANDO ITEM: " . $objItens['pro_nome'] . "Venda: " . $rgv_id_novo.PHP_EOL;
                }
                else{
                    echo "ERRO AO IMPORTAR ITEM: {$objItens['pro_nome']} Venda antiga: {$rgv_id_antigo} Venda nova: {$rgv_id_novo}".PHP_EOL;
                }
                
            }
            else{
                echo "ERRO AO IMPORTAR ITEM: {$objItens['pro_nome']} Venda antiga: {$rgv_id_antigo} Venda nova: {$rgv_id_novo}".PHP_EOL;
            }            
        }
    }
}