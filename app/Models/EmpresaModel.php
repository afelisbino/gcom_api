<?php

namespace App\Models;

use App\Libraries\Uuid;
use CodeIgniter\Model;

class EmpresaModel extends Model
{

    protected $table = "empresa";
    protected $primaryKey = "emp_id";
    protected $allowedFields = ['emp_doc', 'emp_nome', 'emp_ativo', 'emp_key'];
    protected $returnType = 'array';

    public function getCompany(array $where)
    {
        $this->where($where);
        return $this->get()->getRow();
    }

    public function saveCompany($emp_doc, $emp_nome)
    {
        $uuidLib = new Uuid();

        $insert['emp_doc'] = $emp_doc;
        $insert['emp_nome'] = $emp_nome;
        $insert['emp_status'] = 1;
        $insert['emp_key'] = $uuidLib::v4();

        if ($this->save($insert)) {
            return ['status' => true, 'msg' => 'Empresa criada com sucesso!', 'key' => $insert['emp_key']];
        } else {
            return ['status' => false, 'msg' => 'Falha ao cadastrar empresa'];
        }
    }
}
