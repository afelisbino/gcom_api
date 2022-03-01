<?php

namespace App\Models;

class ClienteModel extends EmpresaModel
{
    private $pes_id;
    private $pes_nome;
    private $pes_doc;
    private $pes_tipo;

    public function __construct($pes_id = null, $pes_nome = null, $pes_doc = null, $pes_tipo = null, $emp_id = null, $emp_nome = null, $emp_ativo = null, $emp_key = null, $emp_doc = null){

        parent::__construct($emp_id, $emp_nome, $emp_ativo, $emp_key, $emp_doc);

        $this->pes_id = $pes_id;
        $this->pes_nome = $pes_nome;
        $this->pes_doc = $pes_doc;
        $this->pes_tipo = $pes_tipo;

        helper('functions_helpers');
    }

    private function setPesId(int $pes_id):void{
        $this->pes_id = $pes_id;
    }

    private function setPesNome(string $pes_nome):void{
        $this->pes_nome = Cryptography('encrypt', $pes_nome);
    }

    private function setPesDoc(string $pes_doc):void{
        $this->pes_doc = Cryptography('encrypt', $pes_doc);
    }

    private function setPesTipo(string $pes_tipo):void{
        $this->pes_tipo = $pes_tipo;
    }

    public function getPesId():int{
        return $this->pes_id;
    }

    public function getPesNome():string{
        return $this->pes_nome;
    }

    public function getPesDoc():string{
        return $this->pes_doc;
    }

    public function getPesTipo():string{
        return $this->pes_tipo;
    }

    public function novoCliente(string $pes_nome, string $pes_doc, int $emp_id):array{

        if(empty($pes_nome)){
            return ['status' => false, 'Nome não informado'];
        }
        else if(empty($pes_doc)){
            return ['status' => false, 'Documento não informado'];
        }
        else if(empty($emp_id)){
            return ['status' => false, 'Empresa invalida'];
        }
        else{
            if(strlen(cleanDoc($pes_doc)) == 11){
                if(validateCPF(cleanDoc($pes_doc))){
                    $this->setPesDoc($pes_doc);
                    $this->setPesTipo('pf');
                }
                else{
                    return ['status' => false, 'msg' => "Documento inválido"];
                }
            }
            else if(strlen(cleanDoc($pes_doc)) > 11){
                if(validaCnpj(cleanDoc($pes_doc))){
                    $this->setPesDoc($pes_doc);
                    $this->setPesTipo('pj');
                }
                else{
                    return ['status' => false, 'msg' => "Documento inválido"];
                }
            }
            else{
                return ['status' => false, 'msg' => "Documento incorreto"];
            }
    
            $this->setPesNome($pes_nome);
            $this->setEmpId($emp_id);
            
            return ['status' => true];
        }
    }
}