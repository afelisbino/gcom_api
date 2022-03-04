<?php

namespace App\Entities;

use App\Models\ClienteModel;
use App\Models\EmpresaModel;
use CodeIgniter\Model;

class PessoaEntitiesModel extends Model{
    protected $table = "pessoa";
    protected $primaryKey = "pes_id";
    protected $allowedFields = [
        'pes_nome', 
        'pes_doc', 
        'pes_tipo', 
        'emp_id'
    ];
    
    protected $returnType = 'array';

    public function newPeople(ClienteModel $cliente, EmpresaModel $empresa):bool{

        $pessoa['pes_nome'] = $cliente->getPesNome();
        $pessoa['pes_doc'] = $cliente->getPesDoc();
        $pessoa['pes_tipo'] = $cliente->getPesTipo();
        $pessoa['emp_id'] = $empresa->getEmpId();

        return $this->save($pessoa);
    }

    public function getPeople(array $where):ClienteModel{

        $this->where($where);

        $result = $this->get()->getRow();

        if (empty($result)) {
            return new ClienteModel();
        }
        else{
            return new ClienteModel($result->pes_id, $result->pes_nome, $result->pes_doc, $result->pes_tipo, $result->emp_id);
        }
    }

    public function listPeople(array $where = []):array{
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