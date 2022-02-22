<?php

namespace App\Models;

use App\Libraries\Logging;
use CodeIgniter\Model;

class ProdutoModel extends Model
{
    private $estoque;
    private $historico_saida_produto;
    
    protected $table      = 'produto';
    protected $primaryKey = 'pro_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'pro_codigo', 
        'pro_nome', 
        'pro_valor_venda', 
        'pro_foto',
        'pro_descricao',
        'pro_disponivel',
        'cat_id', 
        'frn_id',
        'emp_id'
    ];

    public function findProduct($where = array()){

        return $this->join('categoria', 'categoria.cat_id = produto.cat_id')
            ->join('fornecedor', 'fornecedor.frn_id = produto.frn_id')
            ->join('estoque', 'estoque.pro_id = produto.pro_id', 'left')
            ->where($where)->get()->getRow();
    }

    public function findAllProduct(array $where){

        $this->join('categoria', 'categoria.cat_id = produto.cat_id', 'left');
        $this->join('fornecedor', 'fornecedor.frn_id = produto.frn_id', 'left');
        $this->where($where);
        $this->orderBy('pro_nome', 'asc');

        return $this->get()->getResultArray();
    }

    public function saveProduct($dados){
        if(empty($dados['pro_codigo'])){
            $this->where('pro_nome', $dados['pro_nome']);
        }
        else{
            $this->where('pro_codigo', $dados['pro_codigo']);
        }

        $this->where('emp_id', $dados['emp_id']);

        $verify = $this->get()->getRow();

        if(empty($verify)){
            if($this->save($dados)){

                $this->estoque = new EstoqueModel();

                $estoque['est_qtd_atual'] = $dados['est_qtd_atual'];
                $estoque['est_qtd_minimo'] = $dados['est_qtd_minimo'];
                $estoque['pro_id'] = $this->getInsertID();
    
                if($this->estoque->save($estoque)){
                    Logging::logSession('product', "Produto cadastrado com sucesso! - ({$_SERVER['REMOTE_ADDR']})", 'info');
                    return array('msg' => 'Produto cadastrado com sucesso', 'status' => true);
                }
                else{
                    Logging::logSession('stock', "Erro ao iniciar estoque do produto {$dados['pro_nome']}: " . $this->estoque->errors() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');
                    return array('msg' => 'Produto cadastrado com sucesso, sem estoque inicializado', 'status' => true);
                }
            }
            else{
                Logging::logSession('product', "Erro ao cadastrar o produto {$dados['pro_nome']}: " . $this->errors() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');
                return array('msg' => 'Produto não cadastrado', 'status' => false);
            }
        }
        else{
            return array('msg' => 'Produto já cadastrado', 'status' => false);
        }
    }

    public function updateProduct($dados){
        $verify = $this->find($dados['pro_id']);

        if(!empty($verify)){
            if($this->save($dados)){

                $this->estoque = new EstoqueModel();

                $estoquePro = $this->estoque->findStorage(['produto.pro_id' => $dados['pro_id']]);
                
                if(!empty($estoquePro)){
                    $estoque['pro_id'] = $dados['pro_id'];
                    $estoque['est_id'] = $estoquePro->est_id;
                    $estoque['est_qtd_atual'] = $dados['est_qtd_atual'];
                    $estoque['est_qtd_minimo'] = $dados['est_qtd_minimo'];

                    if($this->estoque->save($estoque)) {
                        Logging::logSession('product', "Produto atualizado com sucesso! - ({$_SERVER['REMOTE_ADDR']})", 'info');
                        return array('msg' => 'Produto alterado com sucesso', 'status' => true);
                    }
                    else{
                        Logging::logSession('stock', "Erro ao atualizar estoque do produto {$dados['pro_nome']}: " . $this->estoque->errors() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');
                        return array('msg' => 'Não foi possivel atualizar o produto', 'status' => false);
                    } 
                }
                else{
                    $estoque['pro_id'] = $dados['pro_id'];
                    $estoque['est_qtd_atual'] = $dados['est_qtd_atual'];
                    $estoque['est_qtd_minimo'] = 0;

                    if($this->estoque->save($estoque)) {
                        Logging::logSession('product', "Produto atualizado com sucesso! - ({$_SERVER['REMOTE_ADDR']})", 'info');

                        return array('msg' => 'Produto alterado com sucesso', 'status' => true);
                    }
                    else{
                        Logging::logSession('stock', "Erro ao atualizar estoque do produto {$dados['pro_nome']}: " . $this->estoque->errors() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');
                        
                        return array('msg' => 'Não foi possivel atualizar o produto', 'status' => false);
                    } 
                }

                return array('msg' => 'Produto alterado com sucesso', 'status' => true);            
            }
            else{
                Logging::logSession('product', "Erro ao cadastrar o produto {$dados['pro_nome']}: " . $this->errors() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');
                
                return array('msg' => 'Não foi possivel atualizar o produto', 'status' => false);
            }
        }
        else{
            return array('msg' => 'Produto não encontrado', 'status' => false);
        }
    }

    public function deleteProduct($id){
        $this->estoque = new EstoqueModel();

        $verify = $this->find($id);

        if(!empty($verify)){
            $estoque = $this->estoque->findStorage(['produto.pro_id' => $verify['pro_id']]);

            if(!empty($estoque)){

                $this->historico_saida_produto = new HistoricoSaidaProdutoModel();

                $this->historico_saida_produto->where(['est_id' => $estoque->est_id])->delete();

                if($this->estoque->delete($estoque->est_id, false)){
                    if($this->delete($id, false)){
                        Logging::logSession('product', "Produto excluido com sucesso! - ({$_SERVER['REMOTE_ADDR']})", 'info');

                        return array('msg' => 'Produto deletado com sucesso', 'status' => true);
                    }
                    else{
                        Logging::logSession('product', "Erro ao excluir o produto {$estoque->pro_nome}: " . $this->errors() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');
                        return array('status' => false, 'msg' => 'Erro ao deletar, tente novamente');
                    }
                }
                else{
                    Logging::logSession('stock', "Erro ao excluir o produto {$estoque->pro_nome}: " . $this->estoque->errors() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');

                    return array('status' => false, 'msg' => 'Erro ao deletar, tente novamente');
                }
            }
            else if($this->delete($id, false)){
                Logging::logSession('product', "Produto excluido com sucesso! - ({$_SERVER['REMOTE_ADDR']})", 'info');

                return array('msg' => 'Produto deletado com sucesso', 'status' => true);
            }
            else{
                Logging::logSession('product', "Erro ao excluir o produto {$verify['pro_nome']}: " . $this->errors() . " - ({$_SESSION['REMOTE_ADDR']})", 'error');

                return array('status' => false, 'msg' => 'Erro ao deletar, tente novamente');
            }
        }
        else{
            return array('msg' => 'Produto não encontrado', 'status' => false);
        }
    }
}