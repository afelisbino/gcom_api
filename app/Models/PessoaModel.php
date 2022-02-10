<?php

namespace App\Models;

use CodeIgniter\Model;

class PessoaModel extends Model{
    protected $table = "pessoa";
    protected $primaryKey = "pes_id";
    protected $allowedFields = ['pes_nome', 'pes_telefone', 'pes_email', 'emp_id'];
    protected $returnType = 'array';

    public function getPessoa(array $where = []){
        $this->where($where);
        return $this->get()->getRow();
    }
}