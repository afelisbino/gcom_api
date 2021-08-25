<?php
namespace App\Models;

use App\Libraries\Uuid;
use CodeIgniter\Model;

class UuidModel extends Model
{
    protected $table = 'uuid';
    protected $primaryKey = 'uuid_id';
    protected $allowedFields = ['uuid_chave'];
    protected $returntype = 'array';

    public function createKeyUser(){
        $uuidLib = new Uuid();

        do{
            $keyUser = $uuidLib::v4();
            $keyCheck = $this->where(['uuid_chave' => $keyUser])->get()->getRow();
        }
        while(!empty($keyCheck));

        $insert['uuid_chave'] = $keyUser;

        if($this->save($insert)){
            return ['status' => true, 'uuid_chave' => $keyUser, 'uuid_id' => $this->getInsertId()];
        }
        else{
            return ['status' => false, 'msg' => 'Erro ao salvar chave de usuario'];
        }
    }
}