<?php
namespace App\Models;

use App\Libraries\Logging;
use App\Libraries\Uuid;
use CodeIgniter\Model;

class UuidModel extends Model
{
    protected $table = 'uuid';
    protected $primaryKey = 'uuid_id';
    protected $allowedFields = ['uuid_chave'];
    protected $returntype = 'array';

    public function createKeyUser(){
        
        $keyUser = null;

        do{
            $keyUser = Uuid::v4();
            $keyCheck = $this->where(['uuid_chave' => $keyUser])->get()->getRow();
        }
        while(!empty($keyCheck));

        $insert['uuid_chave'] = $keyUser;

        if($this->save($insert)){
            Logging::logSession('uuid', "Token de acesso cadastrado com sucesso - ({$_SESSION['REMOTE_ADDR']})", 'info');
            return ['status' => true, 'uuid_chave' => $keyUser, 'uuid_id' => $this->getInsertId()];
        }
        else{
            Logging::logSession('uuid', "Erro ao criar token de acesso: {$this->errors()} - ({$_SESSION['REMOTE_ADDR']})", 'error');
            return ['status' => false, 'msg' => 'Erro ao salvar chave de usuario'];
        }
    }
}