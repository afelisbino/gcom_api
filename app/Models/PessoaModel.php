<?php

namespace App\Models;

use CodeIgniter\Model;

class PessoaModel extends Model
{
    protected $table = "pessoa";
    protected $primaryKey = "pes_id";
    protected $allowedFields = ['pes_nome', 'emp_id'];
    protected $returnType = 'array';

    public function getPessoa(array $where = [])
    {
        $this->where($where);
        return $this->get()->getRow();
    }

    public function getDadosPessoa($telefone, $emp_id)
    {
        $this->join('telefone', 'telefone.pes_id = pessoa.pes_id');
        $this->join('endereco', 'endereco.pes_id = pessoa.pes_id');

        $this->where('telefone.tel_numero', $telefone);
        $this->where('pessoa.emp_id', $emp_id);

        return $this->get()->getRow();
    }
}
