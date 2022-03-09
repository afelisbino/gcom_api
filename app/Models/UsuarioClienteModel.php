<?php

namespace App\Models;

use App\Entities\Usuario\UsuarioCliente;
use CodeIgniter\Config\Services;
use CodeIgniter\Model;
class UsuarioClienteModel extends Model{

    protected $table = "usuario_cliente";
    protected $primaryKey = "ucl_id";
    protected $allowedFields = ['ucl_usuario', 'ucl_senha', 'uuid_id', 'emp_id', 'pes_id'];
    protected $returnType = 'array';

    public function getUserEmail(array $where):UsuarioCliente{
        $this->join('uuid', 'usuario_cliente.uuid_id = uuid.uuid_id', 'inner');
        $this->join('pessoa', 'pessoa.pes_id = usuario_cliente.pes_id', 'left');
        $this->join('email_pessoa', 'email_pessoa.pes_id = pessoa.pes_id', 'inner');
        $this->join('email', 'email.eml_id = email_pessoa.eml_id', 'left');

        $this->where($where);
        
        $result = $this->get()->getRow();

        if(empty($result)){
            return new UsuarioCliente();
        }
        else{
            return new UsuarioCliente(
                $result->ucl_id,
                $result->ucl_usuario
            );
        }
    }

    public function newUser(UsuarioCliente $usuarioCliente, $emp_id, $uuid_id, $pes_id):bool{
        
        $userObj = $this->where(['ucl_usuario' => $usuarioCliente->getUsuNome(), 'pes_id' => $pes_id])->get()->getRow();

        if(!empty($userObj)){
            return ['status' => false, 'msg' => 'Usuario já existe'];
        }

        $insert['ucl_usuario'] = $usuarioCliente->getUsuNome();
        $insert['ucl_senha'] = $usuarioCliente->getUsuSenha();
        $insert['pes_id'] = $pes_id;
        $insert['emp_id'] = $emp_id;
        $insert['uuid_id'] = $uuid_id;

        return $this->save($insert);    
    }

    public function authenticateUser($emp_id, UsuarioCliente $usuarioCliente):bool{
        $this->join('uuid', 'usuario_cliente.uuid_id = uuid.uuid_id', 'left');
        $this->join('pessoa', 'pessoa.pes_id = usuario_cliente.pes_id', 'left');
        $this->where('ucl_usuario', $usuarioCliente->getUsuNome());
        $this->where('ucl_senha', $usuarioCliente->getUsuSenha());
        $this->where('emp_id', $emp_id);

        $recuperaUsuario = $this->get()->getRow();

        if(empty($recuperaUsuario)){
            return false;
        }
        else{
            if(!Services::session()->has('usuarioCliente')){
                Services::session()->set('usuarioCliente', $recuperaUsuario);
            }

            return true;
        }
    }

    public function updatePassword(UsuarioCliente $usuarioCliente):bool{
        
        $update['ucl_id'] = $usuarioCliente->getUsuId();
        $update['ucl_senha'] = $usuarioCliente->getUsuSenha();
        
        return $this->save($update);
    }
}