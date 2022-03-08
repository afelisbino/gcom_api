<?php

namespace App\Models;

use App\Entities\Telefone\Telefone;
use CodeIgniter\Model;

class TelefoneModel extends Model{

    protected $table = 'telefone';
    protected $primaryKey = 'tel_id';
    protected $allowedFields = [
        'tel_numero',
        'tel_ddd',
        'tel_tipo',
        'tel_whatsapp'
    ];

    protected $returnType = 'array';

    public function newPhone(Telefone $telefone):bool{

        $insert['tel_numero'] = $telefone->getTelNumero();
        $insert['tel_ddd'] = $telefone->getTelDDD();
        $insert['tel_tipo'] = $telefone->getTelWhatsApp();
        $insert['tel_whatsapp'] = $telefone->getTelWhatsApp();

        return $this->save($insert);
    }

    public function updatePhone(Telefone $telefone):bool{
        $update['tel_id'] = $telefone->getTelId();
        $update['tel_numero'] = $telefone->getTelNumero();
        $update['tel_ddd'] = $telefone->getTelDDD();
        $update['tel_tipo'] = $telefone->getTelWhatsApp();
        $update['tel_whatsapp'] = $telefone->getTelWhatsApp();

        return $this->save($update);
    }

    public function deletePhone(int $tel_id):bool{
        return $this->delete($tel_id, true);
    }

    public function getPhone(int $tel_id):Telefone{

        $this->where('tel_id', $tel_id);

        $result = $this->get()->getRow();

        if(!empty($result)){
            return new Telefone(
                $result->tel_id,
                $result->tel_numero,
                $result->tel_ddd,
                $result->tel_tipo,
                $result->tel_whatsapp
            );
        }
        else{
            return new Telefone();
        }
    }
}