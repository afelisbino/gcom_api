<?php

namespace App\Models;

use App\Libraries\Logging;
use App\Models\UuidModel;
use CodeIgniter\Model;

class UsuarioFuncionarioModel extends Model{

    protected $table = "usuario_funcionario";
    protected $primaryKey = "fun_id";
    protected $allowedFields = ['fun_usuario', 'fun_senha', 'fun_ativo', 'fun_administrador','uuid_id', 'emp_id', 'pes_id'];
    protected $returnType = 'array';

    private $uuid;

    public function getUser(array $where){
        $this->where($where);
        return $this->get()->getRow();
    }

    public function getAllUsers(array $where){
        $this->where($where);
        return $this->get()->getResultArray();
    }

    public function saveUser($fun_usuario, $fun_senha, $fun_administrador, $emp_id, $pes_id) {
        $userObj = $this->getUser(['fun_usuario' => $fun_usuario, 'emp_id' => $emp_id]);

        if(!empty($userObj)){
            return ['status' => false, 'msg' => 'Usuario já no sistema, tente outro usuario!'];
        }

        $this->uuid = new UuidModel();
        
        $keyUser = $this->uuid->createKeyUser();

        $insert['fun_usuario'] = $fun_usuario;
        $insert['fun_senha'] = md5($fun_senha);
        $insert['fun_administrador'] = $fun_administrador;
        $insert['pes_id'] = $pes_id;
        $insert['emp_id'] = $emp_id;
        $insert['uuid_id'] = $keyUser['uuid_id'];
        $insert['fun_ativo'] = 1;

        if($this->save($insert)){
            Logging::logSession('employee', "Usuario cadastrado com sucesso - ({$_SESSION['REMOTE_ADDR']})", "info");
            return ['status' => true, 'msg' => 'Usuario salvo com sucesso!', 'key' => $keyUser['uuid_chave']];
        }
        else{
            Logging::logSession('employee', "Erro ao cadastrar usuario: {$this->errors()} - ({$_SESSION['REMOTE_ADDR']})", "error");
            return ['status' => false, 'msg' => 'Erro ao salvar novo usuario, tente novamente!'];
        }        
    }

    public function updatePassUser($fun_id, $fun_senha){
        
        $update['fun_id'] = $fun_id;
        $update['fun_senha'] = md5($fun_senha);
        
        if($this->save($update)){
            Logging::logSession('employee', "Usuario atualizado com sucesso - ({$_SESSION['REMOTE_ADDR']})", "info");
            return ['status' => true, 'msg' => 'Usuario alterado com sucesso!'];
        }
        else{
            Logging::logSession('employee', "Erro ao atualizar usuario: {$this->errors()} - ({$_SESSION['REMOTE_ADDR']})", "error");
            return ['status' => false, 'msg' => 'Erro ao alterar usuario, tente novamente!'];
        }  
    }

    public function updateStatusUser($fun_id, $fun_status){
        
        $update['fun_id'] = $fun_id;
        $update['fun_ativo'] = $fun_status;
        
        if($this->save($update)){
            Logging::logSession('employee', "Usuario atualizado com sucesso - ({$_SESSION['REMOTE_ADDR']})", "info");
            return ['status' => true, 'msg' => 'Usuario alterado com sucesso!'];
        }
        else{
            Logging::logSession('employee', "Erro ao atualizar usuario: {$this->errors()} - ({$_SESSION['REMOTE_ADDR']})", "error");
            return ['status' => false, 'msg' => 'Erro ao alterar usuario, tente novamente!'];
        }    
    }

    public function loginUser($fun_usuario, $fun_senha){
        $this->join('uuid', 'uuid.uuid_id = usuario_funcionario.uuid_id', 'left');
        $this->join('pessoa', 'pessoa.pes_id = usuario_funcionario.pes_id', 'left');
        $this->where('fun_usuario', $fun_usuario);
        $this->where('fun_senha', md5($fun_senha));
        
        return $this->get()->getRow();
    }
}