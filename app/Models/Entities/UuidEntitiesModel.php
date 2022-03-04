<?php

namespace App\Models\Entities;

use App\Models\UuidModel as ModelsUuidModel;
use CodeIgniter\Model;

class UuidEntitiesModel extends Model
{
    protected $table = 'uuid';
    protected $primaryKey = 'uuid_id';
    protected $allowedFields = ['uuid_chave'];
    protected $returntype = 'array';

    public function newUuid(string $uuid_chave):ModelsUuidModel
    {
        $insert['uuid_chave'] = $uuid_chave;

        if ($this->save($insert)) {
            return new ModelsUuidModel((int) $this->getInsertID(), $insert['uuid_chave']);
        } 
        else {
            return new ModelsUuidModel(null, null);
        }
    }
}
