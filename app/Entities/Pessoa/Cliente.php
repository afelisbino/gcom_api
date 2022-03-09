<?php

namespace App\Entities\Pessoa;

use App\Entities\Empresa\Empresa;
use App\Entities\Usuario\UsuarioCliente;
use App\Models\PessoaModel;

class Cliente extends Pessoa {    

    public function __construct(int $pes_id = null, string $pes_nome = null, string $pes_doc = null, string $pes_tipo = null){

        parent::__construct($pes_id, $pes_nome, $pes_doc, $pes_tipo);

        helper('functions_helpers');
    }

    public function salvarCliente(Pessoa $cliente, Empresa $empresa, UsuarioCliente $usuarioCliente):array{

        if(strlen(cleanDoc($cliente->getPesDoc())) == 11){
            if(validateCPF(cleanDoc($cliente->getPesDoc()))){
                $this->setPesTipo('pf');
            }
            else{
                return ['status' => false, 'msg' => "Documento inválido"];
            }
        }
        else if(strlen(cleanDoc($cliente->getPesDoc())) > 11){
            if(validaCnpj(cleanDoc($cliente->getPesDoc()))){
                $this->setPesTipo('pj');
            }
            else{
                return ['status' => false, 'msg' => "Documento inválido"];
            }
        }
        else{
            return ['status' => false, 'msg' => "Documento incorreto"];
        }

        $this->setPesNome($cliente->getPesNome());
        $this->setPesDoc($cliente->getPesDoc());

        $clienteModel = new PessoaModel();

        $verificaClienteExistente = $clienteModel->getPeople(['pes_doc' => $this->getPesDoc()]);

        if(!empty($verificaClienteExistente->getPesId())){
            return ['status' => false, 'msg' => 'Pessoa já existe'];
        }

        $salvaCliente = $clienteModel->newPeople($this, $empresa);
        
        if($salvaCliente){
            
            $usuarioClienteEntitie = new UsuarioCliente();

            $salvaNovoUsuario = $usuarioClienteEntitie->salvarUsuario($usuarioCliente, $clienteModel->getInsertID(), $empresa->getEmpId());

            if($salvaNovoUsuario['status']){
                return ['status' => true, 'msg' => 'Cliente salvo com sucesso!'];
            }
            else{
                return $salvaNovoUsuario;
            }
        }
        else{
            return ['status' => false, 'msg' => "Falha ao salvar novo cliente"];
        }    
    }

    public function buscarCliente(array $filtros = []):Cliente{

        if(isset($filtros['pes_doc']) && !empty($filtros['pes_doc'])){
            $where['pes_doc'] = Cryptography('encrypt', $filtros['pes_doc']);
        }
        else if(isset($filtros['pes_nome']) && !empty($filtros['pes_nome'])){
            $where['pes_nome'] = Cryptography('encrypt', $filtros['pes_nome']);
        }
        
        $where['emp_id'] = $filtros['emp_id'];

        $entitieCliente = new PessoaModel();

        $recuperaCliente = $entitieCliente->getPeople($where);

        return $recuperaCliente;
    }

    public function listarCliente(array $where = []):array{
          
        $entitieCliente = new PessoaModel();

        $recuperaListCliente = $entitieCliente->listPeople($where);

        if(empty($recuperaListCliente)){
            $resp['status'] = false;
            $resp['msg'] = "Nenhum cliente encontrado";
        }
        else{
            $resp['status'] = true;

            $l = 0;

            foreach($recuperaListCliente as $cliente){
                $resp['data'][$l]['pes_nome'] = Cryptography('decrypt', $cliente->getPesNome());
                $resp['data'][$l]['pes_doc'] = mascara_doc(cleanDoc(Cryptography('decrypt', $cliente->getPesDoc())));

                $l++;
            }
        }

        return $resp;
    }
}