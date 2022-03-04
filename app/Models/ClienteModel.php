<?php

namespace App\Models;

use App\Models\Entities\PessoaEntitiesModel;

class ClienteModel extends PessoaModel {    

    public function __construct($pes_id = null, $pes_nome = null, $pes_doc = null, $pes_tipo = null, $emp_id = null, $emp_nome = null, $emp_ativo = null, $emp_key = null, $emp_doc = null){

        parent::__construct($pes_id = null, $pes_nome = null, $pes_doc = null, $pes_tipo = null, $emp_id = null, $emp_nome = null, $emp_ativo = null, $emp_key = null, $emp_doc = null);

        helper('functions_helpers');
    }

    public function salvarCliente(ClienteModel $cliente):array{

        if(strlen(cleanDoc($cliente->getPesDoc())) == 11){
            if(validateCPF(cleanDoc($cliente->getPesDoc()))){
                $cliente->setPesTipo('pf');
            }
            else{
                return ['status' => false, 'msg' => "Documento inválido"];
            }
        }
        else if(strlen(cleanDoc($cliente->getPesDoc())) > 11){
            if(validaCnpj(cleanDoc($cliente->getPesDoc()))){
                $cliente->setPesTipo('pj');
            }
            else{
                return ['status' => false, 'msg' => "Documento inválido"];
            }
        }
        else{
            return ['status' => false, 'msg' => "Documento incorreto"];
        }

        $cliente->setPesNome($cliente->getPesNome());
        $cliente->setPesDoc($cliente->getPesDoc());

        $entitieCliente = new PessoaEntitiesModel();

        $verificaClienteExistente = $entitieCliente->getPeople(['pes_doc' => $cliente->getPesDoc()]);

        if(!empty($verificaClienteExistente->getPesId())){
            return ['status' => false, 'msg' => 'Pessoa já existe'];
        }

        $salvaCliente = $entitieCliente->newPeople($cliente);
        
        if($salvaCliente){
            return ['status' => true, 'msg' => 'Cliente salvo com sucesso!'];
        }
        else{
            return ['status' => false, 'msg' => "Falha ao salvar novo cliente"];
        }    
    }

    public function buscarCliente(array $filtros = []):ClienteModel{

        if(isset($filtros['pes_doc']) && !empty($filtros['pes_doc'])){
            $where['pes_doc'] = Cryptography('encrypt', $filtros['pes_doc']);
        }
        else if(isset($filtros['pes_nome']) && !empty($filtros['pes_nome'])){
            $where['pes_nome'] = Cryptography('encrypt', $filtros['pes_nome']);
        }
        
        $where['emp_id'] = $filtros['emp_id'];

        $entitieCliente = new PessoaEntitiesModel();

        $recuperaCliente = $entitieCliente->getPeople($where);

        return $recuperaCliente;
    }

    public function listarCliente(array $where = []):array{
          
        $entitieCliente = new PessoaEntitiesModel();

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