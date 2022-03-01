<?php

namespace App\Models;

use CodeIgniter\Model;

class PessoaBancoModel extends Model{
    protected $table = "pessoa";
    protected $primaryKey = "pes_id";
    protected $allowedFields = ['pes_nome', 'pes_doc', 'pes_tipo', 'emp_id'];
    protected $returnType = 'array';

    public function getPessoa(array $where = []){
        $this->where($where);
        return $this->get()->getRow();
    }

    public function salvarCliente(ClienteModel $cliente){

        $pessoa['pes_nome'] = $cliente->getPesNome();
        $pessoa['pes_doc'] = $cliente->getPesDoc();
        $pessoa['pes_tipo'] = $cliente->getPesTipo();
        $pessoa['emp_id'] = $cliente->getEmpId();

        return $this->save($pessoa);
    }

    public function buscarPessoa(array $where):ClienteModel{
        $this->where($where);

        $result = $this->get()->getRow();

        return new ClienteModel($result->pes_id, $result->pes_nome, $result->pes_doc, $result->pes_tipo, $result->emp_id);
    }

    public function listarPessoa(array $where = []):array{
        $this->where($where);

        $result = $this->get()->getResultArray();

        $ret = [];
        $l = 0;

        foreach ($result as $pessoa){
            $ret[$l] = new ClienteModel($pessoa['pes_id'], $pessoa['pes_nome'], $pessoa['pes_doc'], $pessoa['pes_tipo'], $pessoa['emp_id']);

            $l++;
        }

        return $ret;
    }
}