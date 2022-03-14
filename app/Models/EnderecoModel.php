<?php

namespace App\Models;

use App\Entities\Endereco\Endereco;
use CodeIgniter\Model;

class EnderecoModel extends Model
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

    public function newAddress(Endereco $endereco):bool{

        $insert['end_logradouro'] = $endereco->getEndLogradouro();
        $insert['end_numero'] = $endereco->getEndNumero();
        $insert['end_bairro'] = $endereco->getEndBairro();
        $insert['end_cidade'] = $endereco->getEndCidade();
        $insert['end_complemento'] = $endereco->getEndComplemento();
        $insert['end_cep'] = $endereco->getEndCep();
        $insert['end_estado'] = $endereco->getEndEstado();

        return $this->save($insert);
    }

    public function updateAddress(Endereco $endereco):bool{

        $update['end_id'] = $endereco->getEndId();
        $update['end_logradouro'] = $endereco->getEndLogradouro();
        $update['end_numero'] = $endereco->getEndNumero();
        $update['end_bairro'] = $endereco->getEndBairro();
        $update['end_cidade'] = $endereco->getEndCidade();
        $update['end_complemento'] = $endereco->getEndComplemento();
        $update['end_cep'] = $endereco->getEndCep();
        $update['end_estado'] = $endereco->getEndEstado();

        return $this->save($update);
    }

    public function deleteAddress(int $end_id):bool{
        return $this->delete($end_id);
    }

    public function getAddress(array $where):Endereco{
        
        $this->join('endereco_pessoa', 'endereco_pessoa.end_id = endereco.end_id', 'inner');
        $this->join('uuid', 'uuid.uuid_id = endereco_pessoa.uuid_id', 'left');
        $this->where($where);

        $recuperaEndereco = $this->get()->getRow();

        if(!empty($recuperaEndereco)){
            return new Endereco(
                $recuperaEndereco->end_id, 
                $recuperaEndereco->end_logradouro, 
                $recuperaEndereco->end_numero, 
                $recuperaEndereco->end_bairro, 
                $recuperaEndereco->end_complemento, 
                $recuperaEndereco->end_cep, 
                $recuperaEndereco->end_cidade, 
                $recuperaEndereco->end_estado
            );
        }
        else{
            return new Endereco();
        }
    }
}
