<?php

namespace App\Controllers;

use App\Models\EstoqueModel;
use App\Models\ProdutoModel;
use CodeIgniter\RESTful\ResourceController;

class CorrecaoEstoqueProdutoController extends ResourceController
{
    public function corrigiEstoqueProduto($emp_id)
    {
        $produtoModel = new ProdutoModel();
        $estoqueModel = new EstoqueModel();

        $listaProdutoModel = $produtoModel->where('emp_id', $emp_id)->findAll();

        foreach ($listaProdutoModel as $produtos) {

            $existeProdutoEstoque = $estoqueModel->where('pro_id', $produtos['pro_id'])->first();

            if (empty($existeProdutoEstoque)) {
                $estoque['est_qtd_atual'] = 0;
                $estoque['est_qtd_minimo'] = 0;
                $estoque['pro_id'] = $produtos['pro_id'];

                if ($estoqueModel->save($estoque)) {
                    print_r(array("status" => true, "msg" => "Estoque criado com sucesso!"));
                } else {
                    print_r(array("status" => false, "msg" => "Erro ao criar estoque!", "erro" => $estoqueModel->errors()));
                }
            } else {
                print_r(array("status" => false, "msg" => "Já existe estoque para este produto!"));
            }
        }
    }
}
