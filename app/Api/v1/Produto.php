<?php

namespace App\Api\v1;

use App\Libraries\Logging;
use App\Models\CategoriaModel;
use App\Models\EmpresaModel;
use App\Models\FornecedorModel;
use App\Models\ProdutoModel;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;

class Produto extends ResourceController{

    private $produto;
    private $categoria;
    private $fornecedor;
    private $empresa;
    private $session;
    private $emp_id;

    protected $format = 'json';

    public function __construct(){
        
        $this->produto = new ProdutoModel();
        $this->fornecedor = new FornecedorModel();
        $this->categoria = new CategoriaModel();
        $this->session = Services::session();
        $this->empresa = new EmpresaModel();

        helper(['functions_helpers']);

        $isCompany = $this->empresa->getCompany(['emp_key' => $this->session->get('token_company'), 'emp_ativo' => 1]);
        
        if(empty($isCompany)){
            Logging::logSession('product', "Empresa não ativa {$isCompany->emp_nome}. ({$_SESSION['REMOTE_ADDR']})", "error");

            return $this->respond(['status' => false, 'msg' => 'Empresa não ativa, entre em contato com o desenvolvedor!'], 400, 'Error');
        }

        $this->emp_id = $isCompany->emp_id;
    }

    public function index(){
        $filtro = $_GET;

        if(!empty($filtro['cat_id'])){
            $where['cat_id'] = $filtro['cat_id'];
        }
        
        if(!empty($filtro['frn_id'])){
            $where['frn_id'] = $filtro['frn_id'];
        }
        
        $where['emp_id'] = $this->emp_id;

        $ret = $this->produto->where($where)->findAll();

        $resp = array(
            'data' => array(),
            'recordsTotal' => count($ret),
            'recordsFiltered' => count($ret),
        );

        $l = 0;

        if(!empty($ret)){

            foreach($ret as $obj){
                $opc = "<button class='btn btn-primary' onclick='buscarProduto({$obj['pro_id']})' title='Editar produto'><span class='fas fa-edit'></span></button>";
                $opc .= "<button class='btn btn-danger' onclick='deletarProduto({$obj['pro_id']})' title='Excluir produto'><span class='fas fa-eraser'></span></button>";

                $categoria = $this->categoria->find($obj['cat_id']);
                $fornecedor = $this->fornecedor->find($obj['frn_id']);

                $resp['data'][$l][] = $opc;
                $resp['data'][$l][] = !empty($obj['pro_codigo']) ? $obj['pro_codigo'] : "--"; 
                $resp['data'][$l][] = ucfirst($obj['pro_nome']);
                $resp['data'][$l][] = numeroMoeda($obj['pro_valor_venda'], true);
                $resp['data'][$l][] = ucfirst($categoria['cat_nome']);
                $resp['data'][$l][] = ucfirst($fornecedor['frn_nome']);

                $l++;
            }
        }

        return $this->respond($resp, 200, 'Sucesso');
    }

    public function newProduct(){
        $dados = $this->request->getPost();
        $foto = $this->request->getFile('img_produto');

        if (!isset($dados['pro_nome']) || empty($dados['pro_nome'])) {
            return $this->respond(['msg' => 'Nome não informado', 'status' => false], 200, "Não informado");
        } 
        else if (!isset($dados['pro_valor_venda']) || empty($dados['pro_valor_venda'])) {
            return $this->respond(['msg' => 'Valor do produto não informado', 'status' => false], 200, "Não informado");
        } 
        else if (!isset($dados['cat_id']) || empty($dados['cat_id'])) {
            return $this->respond(['msg' => 'Categoria não informado', 'status' => false], 200, "Não informado");
        } 
        else if (!isset($dados['frn_id']) || empty($dados['frn_id'])) {
            return $this->respond(['msg' => 'Fornecedor não informado', 'status' => false], 200, "Não informado");
        } 
        else {
            if(!empty($foto)){
                $name = $foto->getRandomName();
                if (!$foto->move(WRITEPATH . "uploads/", $name)) {
                    Logging::logSession('product', "Não foi possivel salvar arquivo do produto {$dados['pro_nome']}: " . $foto->getErrorString() . " - ({$_SERVER['REMOTE_ADDR']})", 'error');
                } else {
                    $dados['pro_foto'] = "uploads/" . $name;
                }
            }
            else{
                $dados['pro_foto'] = "uploads/product.png";
            }

            $dados['emp_id'] = $this->emp_id;

            $ret = $this->produto->saveProduct($dados);

            if ($ret['status'] == true) {
                return $this->respondCreated($ret, 'Sucesso');
            } else {
                return $this->respond($ret, 200, 'Ok');
            }
        }
    }

    public function updateProduct(){
        $dados = $this->request->getPost();
        $foto = $this->request->getFile('img_produto');

        if (!isset($dados['pro_id']) || empty($dados['pro_id'])) {
            return $this->respond(['msg' => 'Produto não encontrado', 'status' => false], 200, "Não encontrado");
        } else if (!isset($dados['pro_nome']) || empty($dados['pro_nome'])) {
            return $this->respond(['msg' => 'Nome não informado', 'status' => false], 200, "Não informado");
        } else if (!isset($dados['pro_valor_venda']) || empty($dados['pro_valor_venda'])) {
            return $this->respond(['msg' => 'Valor do produto não informado', 'status' => false], 200, "Não informado");
        } else if (!isset($dados['cat_id']) || empty($dados['cat_id'])) {
            return $this->respond(['msg' => 'Categoria não informado', 'status' => false], 200, "Não informado");
        } else if (!isset($dados['frn_id']) || empty($dados['frn_id'])) {
            return $this->respond(['msg' => 'Fornecedor não informado', 'status' => false], 200, "Não informado");
        } else {
            if(!empty($foto)){
                $name = $foto->getRandomName();
                if (!$foto->move(WRITEPATH . "uploads/", $name)) {
                    Logging::logSession('product', 'Não foi possivel salvar arquivo: ' . $foto->getErrorString() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');
                } else {
                    $dados['pro_foto'] = "uploads/" . $name;
                }
            }

            $dados['emp_id'] = $this->emp_id;

            $ret = $this->produto->updateProduct($dados);

            if ($ret['status'] === true) {
                return $this->respondUpdated($ret, 'Sucesso');
            } else {
                return $this->respond($ret, 200, "Ok");
            }
        }
    }

    public function deleteProduct(){

        $dados = $this->request->getRawInput();

        if(!isset($dados['pro_id']) || empty($dados['pro_id'])){
            return $this->respond(['msg' => 'Produto não informado', 'status' => false], 200, "Não encontrado");
        }
        else{
            $ret = $this->produto->deleteProduct($dados['pro_id']);

            if($ret['status'] === true){
                return $this->respondDeleted($ret, 'Sucesso');
            }
            else{
                return $this->respond($ret, 200, "Ok");
            }
        }
    }

    public function searchProductId(){

        $dados = $this->request->getGet();

        if(!isset($dados['pro_id']) || empty($dados['pro_id'])){
            return $this->respond(['msg' => 'Produto não encontrado', 'status' => false], 200, "Não encontrado");
        }
        else{
            $ret = $this->produto->findProduct(['produto.pro_id' => $dados['pro_id'], 'produto.emp_id' => $this->emp_id]);

            if(empty($ret)){
                return $this->respond(['msg' => 'Produto não encontrado', 'status' => false], 200, "Não encontrado");
            }
            else{
                return $this->respond($ret, 200, "Ok");
            }
        }
    }

    public function searchProductCodBarra(){
        $dados = $this->request->getGet();

        if(!isset($dados['barcode']) || empty($dados['barcode'])){
            return $this->respond(['msg' => 'Produto não encotrado', 'status' => false], 200, "Não encontrado");
        }
        else{
            $ret = $this->produto->findProduct(['produto.pro_codigo' => $dados['barcode'], 'produto.emp_id' => $this->emp_id]);

            if(empty($ret)){
                return $this->respond(['msg' => 'Produto não encontrado', 'status' => false], 200, "Não encontrado");
            }
            else{
                return $this->respond($ret, 200, "Ok");
            }
        }
    }

    public function listAllProduct(){
        $ret = $this->produto->where(['produto.emp_id' => $this->emp_id])->findAll();

        return $this->respond($ret, 200, "Ok");
    }

    public function avaliableProduct(){
        $dados = $this->request->getRawInput();

        if(!isset($dados['pro_id']) || empty($dados['pro_id'])){
            return $this->respond(['status' => false, 'msg' => 'Produto não encontrado!'], 400, "Erro");
        }

        if($this->produto->save(['pro_id' => $dados['pro_id'], 'pro_disponivel' => 1])){
            return $this->respondUpdated(['status' => true, 'msg' => "Produto disponivel com sucesso!"], "Sucesso");
        }
        else{
            return $this->respond(['status' => false, 'msg' => "Erro ao disponibilizar o produto!"], 400, "Erro");
        }
    }

    public function pauseProduct(){
        $dados = $this->request->getRawInput();

        if(!isset($dados['pro_id']) || empty($dados['pro_id'])){
            return $this->respond(['status' => false, 'msg' => 'Produto não encontrado!'], 400, "Erro");
        }

        if($this->produto->save(['pro_id' => $dados['pro_id'], 'pro_disponivel' => 0])){
            return $this->respondUpdated(['status' => true, 'msg' => "Produto pausado com sucesso!"], "Sucesso");
        }
        else{
            return $this->respond(['status' => false, 'msg' => "Erro ao pausar o produto!"], 400, "Erro");
        }
    }

    public function listDisabledProduct(){

        $ret = $this->produto->where(['pro_disponivel' => 0, 'emp_id' => $this->emp_id])->findAll();

        return $this->respond($ret, 200, "Ok");
    }

}