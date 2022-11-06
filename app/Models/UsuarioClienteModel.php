<?php

namespace App\Models;

use App\Models\UuidModel;
use CodeIgniter\Model;

class UsuarioClienteModel extends Model{

    protected $table = "usuario_cliente";
    protected $primaryKey = "ucl_id";
    protected $allowedFields = ['ucl_usuario', 'ucl_senha', 'uuid_id', 'emp_id', 'pes_id'];
    protected $returnType = 'array';

    private $uuid;

    public function getUser(array $where){
        $this->join('uuid', 'usuario_cliente.uuid_id = uuid.uuid_id', 'left');
        $this->where($where);
        return $this->get()->getRow();
    }

    public function getAllUsers(array $where){
        $this->where($where);
        return $this->get()->getResultArray();
    }

    public function saveUser($ucl_usuario, $ucl_senha, $emp_id, $pes_id) {
        
        $userObj = $this->where(['ucl_usuario' => $ucl_usuario])->get()->getRow();

        if(!empty($userObj)){
            return ['status' => false, 'msg' => 'Usuario já no sistema, tente outro usuario!'];
        }

        $this->uuid = new UuidModel();
        
        $keyUser = $this->uuid->createKeyUser();

        $insert['ucl_usuario'] = $ucl_usuario;
        $insert['ucl_senha'] = md5($ucl_senha);
        $insert['pes_id'] = $pes_id;
        $insert['emp_id'] = $emp_id;
        $insert['uuid_id'] = $keyUser['uuid_id'];

        if($this->save($insert)){
            return ['status' => true, 'msg' => 'Usuario salvo com sucesso!', 'key' => $keyUser['uuid_chave']];
        }
        else{
            return ['status' => false, 'msg' => 'Erro ao salvar novo usuario, tente novamente!'];
        }        
    }

    public function loginUser($emp_id, $ucl_usuario, $ucl_senha){
        $this->join('uuid', 'usuario_cliente.uuid_id = uuid.uuid_id', 'left');
        $this->where('ucl_usuario', $ucl_usuario);
        $this->where('ucl_senha', md5($ucl_senha));
        $this->where('emp_id', $emp_id);

        return $this->get()->getRow();
    }

    public function updatePassUser($ucl_id, $ucl_senha){
        
        $update['ucl_id'] = $ucl_id;
        $update['ucl_senha'] = md5($ucl_senha);
        
        if($this->save($update)){
            return ['status' => true, 'msg' => 'Usuario alterado com sucesso!'];
        }
        else{
            return ['status' => false, 'msg' => 'Erro ao alterar usuario, tente novamente!'];
        }  
    }
}