<?php

namespace App\Models\Entities;

use App\Models\EnderecoModel;
use CodeIgniter\Model;

class EnderecoEntitiesModel extends Model
{
    protected $table = "endereco";
    protected $primaryKey = "end_id";
    protected $allowedFields = [
        'end_logradouro', 
        'end_numero', 
        'end_bairro', 
        'end_cidade',
        'end_complemento',
        'end_cep',
        'end_estado'
    ];
    
    protected $returnType = 'array';

    public function newAddress(EnderecoModel $endereco):void{

        $insert['end_logradouro'] = $endereco->getEndLogradouro();
        $insert['end_numero'] = $endereco->getEndNumero();
        $insert['end_bairro'] = $endereco->getEndBairro();
        $insert['end_cidade'] = $endereco->getEndCidade();
        $insert['end_complemento'] = $endereco->getEndComplemento();
        $insert['end_cep'] = $endereco->getEndCep();
        $insert['end_estado'] = $endereco->getEndEstado();

        $this->save($insert);
    }

    public function updateAddress(EnderecoModel $endereco):void{

        $update['end_id'] = $endereco->getEndId();
        $update['end_logradouro'] = $endereco->getEndLogradouro();
        $update['end_numero'] = $endereco->getEndNumero();
        $update['end_bairro'] = $endereco->getEndBairro();
        $update['end_cidade'] = $endereco->getEndCidade();
        $update['end_complemento'] = $endereco->getEndComplemento();
        $update['end_cep'] = $endereco->getEndCep();
        $update['end_estado'] = $endereco->getEndEstado();

        $this->save($update);
    }

    public function deleteAddress(int $end_id):bool{
        return $this->delete($end_id);
    }

    public function getAddress(array $where):EnderecoModel{
        
        $this->join('endereco_pessoa', 'endereco_pessoa.end_id = endereco.end_id', 'inner');
        $this->join('uuid', 'uuid.uuid_id = endereco_pessoa.uuid_id', 'left');
        $this->where($where);

        $recuperaEndereco = $this->get()->getRow();

        if(empty($recuperaEndereco)){
            return new EnderecoModel($recuperaEndereco->end_id, $recuperaEndereco->end_logradouro, $recuperaEndereco->end_numero, $recuperaEndereco->end_bairro, $recuperaEndereco->end_complemento, $recuperaEndereco->end_cep, $recuperaEndereco->end_cidade, $recuperaEndereco->end_estado);
        }
        else{
            return new EnderecoModel();
        }
    }
}
