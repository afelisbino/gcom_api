<?php

namespace App\Models;

use App\Entities\Email\Email;
use App\Entities\Pessoa\Pessoa;
use App\Entities\Uuid\Uuid;
use CodeIgniter\Model;

class EmailPessoaModel extends Model{

    protected $table = 'email_pessoa';
    protected $primaryKey = 'eml_id';
    protected $allowedFields = [
        'pes_id',
        'uuid_id'
    ];

    protected $returnType = 'array';

    public function newPeopleEmail(Email $email, Pessoa $pessoa, Uuid $uuid):bool{
        
        $insert['eml_id'] = $email->getEmlId();
        $insert['pes_id'] = $pessoa->getPesId();
        $insert['uuid_id'] = $uuid->getUuidId();

        return $this->save($insert);
    }

    public function deletePeopleEmail(int $eml_id):bool{
        return $this->delete($eml_id, true);
    }

    public function listPeopleEmail(int $pes_id):array{

        $this->join('email', 'email.eml_id = email_pessoa.eml_id', 'inner');
        $this->where('email_pessoa.pes_id', $pes_id);

        $result = $this->get()->getResultArray();

        $resp = [];
        $l = 0;

        foreach ($result as $email){ 
            $resp[$l] = new Email($email['eml_id'], $email['eml_email']);

            $l++;
        }

        return $resp;
    }

}