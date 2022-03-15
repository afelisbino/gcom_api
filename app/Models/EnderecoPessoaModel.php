<?php

namespace App\Models;

use App\Entities\Endereco\Endereco;
use CodeIgniter\Model;

class EnderecoPessoaModel extends Model{

    protected $table = "endereco_pessoa";
    protected $allowedFields = [
        "end_id",
        'uuid_id',
        'pes_id'
    ];
    
    protected $returnType = 'array';

    public function newPeopleAddress($pes_id, $uuid_id, $end_id):bool{
        
        $insert['pes_id'] = $pes_id;
        $insert['end_id'] = $end_id;
        $insert['uuid_id'] = $uuid_id;

        return $this->save($insert);
    }

    public function deletePeopleAddress($end_id, $pes_id){

        $this->where('pes_id', $pes_id);
        $this->where('end_id', $end_id);
        $this->delete();
    }

    public function listAddress(array $where = []):array{
        
        $this->join('endereco', 'endereco_pessoa.end_id = endereco.end_id', 'inner');
        $this->join('uuid', 'uuid.uuid_id = endereco_pessoa.uuid_id', 'left');
        $this->where($where);
        $this->orderBy('endereco.end_logradouro', "ASC");

        $recuperaListaEndereco = $this->get()->getResultArray();

        $resp = [];
        $l = 0;

        foreach($recuperaListaEndereco as $endereco){

            $resp[$l] = new Endereco(
                $endereco['end_id'], 
                $endereco['end_logradouro'], 
                $endereco['end_numero'], 
                $endereco['end_bairro'], 
                $endereco['end_complemento'], 
                $endereco['end_cep'], 
                $endereco['end_cidade'], 
                $endereco['end_estado']
            );

            $l++;
        }

        return $resp;
    }
}