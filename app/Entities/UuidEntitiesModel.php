<?php

namespace App\Entities;

use App\Models\UuidModel;
use CodeIgniter\Model;

class UuidEntitiesModel extends Model
{
    protected $table = 'uuid';
    protected $primaryKey = 'uuid_id';
    protected $allowedFields = ['uuid_chave'];
    protected $returntype = 'array';

    public function newUuid(string $uuid_chave):UuidModel
    {
        $insert['uuid_chave'] = $uuid_chave;

        if ($this->save($insert)) {
            return new UuidModel((int) $this->getInsertID(), $insert['uuid_chave']);
        } 
        else {
            return new UuidModel(null, null);
        }
    }
}
