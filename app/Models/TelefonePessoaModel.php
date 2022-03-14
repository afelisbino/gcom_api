<?php

namespace App\Models;

use App\Entities\Pessoa\Pessoa;
use App\Entities\Telefone\Telefone;
use App\Entities\Uuid\Uuid;
use CodeIgniter\Model;

class TelefonePessoaModel extends Model{

    protected $table = 'telefone_pessoa';
    protected $allowedFields = [
        'tel_id',
        'pes_id',
        'uuid_id'
    ];

    protected $returnType = 'array';

    public function newPeoplePhone(Telefone $telefone, Pessoa $pessoa, Uuid $uuid):bool{
        $insert['tel_id'] = $telefone->getTelId();
        $insert['pes_id'] = $pessoa->getPesId();
        $insert['uuid_id'] = $uuid->getUuidId();

        return $this->save($insert);
    }

    public function deletePeoplePhone(int $tel_id):void{

        $this->where('tel_id', $tel_id);
        $this->delete();
    }

    public function listPeoplePhone(int $pes_id):array{

        $this->join('telefone', 'telefone.tel_id = telefone_pessoa.tel_id', 'inner');

        $this->where('pes_id', $pes_id);
        $result = $this->get()->getResultArray();

        $resp = [];
        $l = 0;

        foreach ($result as $phone) {
            $resp[$l] = new Telefone(
                $phone['tel_id'],
                $phone['tel_numero'],
                $phone['tel_ddd'],
                $phone['tel_tipo'],
                $phone['tel_whatsapp']
            );

            $l++;
        }

        return $resp;
    }
}
