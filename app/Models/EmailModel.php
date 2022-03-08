<?php

namespace App\Models;

use App\Entities\Email\Email;
use CodeIgniter\Model;

class EmailModel extends Model{

    protected $table = 'email';
    protected $primaryKey = 'eml_id';
    protected $allowedFields = [
        'eml_email'
    ];
    protected $returnType = 'array';

    public function newEmail(Email $email):bool{

        $insert['eml_email'] = $email->getEmlEmail();

        return $this->save($insert);
    }

    public function updateEmail(Email $email):bool{
        $update['eml_id'] = $email->getEmlId();
        $update['eml_email'] = $email->getEmlEmail();

        return $this->save($update);
    }

    public function deleteEmail(int $eml_id):bool{

        return $this->delete($eml_id, true);
    }

    public function getEmail(int $eml_id):Email{

        $this->where('eml_id', $eml_id);
        
        $result = $this->get()->getRow();

        if(!empty($result)){
            return new Email($result->eml_id, $result->eml_email);
        }
        else{
            return new Email();
        }
    }
}