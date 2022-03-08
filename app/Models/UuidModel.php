<?php

namespace App\Models;

use App\Entities\Uuid\Uuid;
use CodeIgniter\Model;

class UuidModel extends Model
{
    protected $table = 'uuid';
    protected $primaryKey = 'uuid_id';
    protected $allowedFields = ['uuid_chave'];
    protected $returntype = 'array';

    public function newUuid(string $uuid_chave):Uuid
    {
        $insert['uuid_chave'] = $uuid_chave;

        if ($this->save($insert)) {
            return new Uuid((int) $this->getInsertID(), $insert['uuid_chave']);
        } 
        else {
            return new Uuid(null, null);
        }
    }
}
