<?php

namespace App\Models;

use App\Libraries\Uuid;
use App\Models\Entities\UuidEntitiesModel;

class UuidModel {

    private $uuid_id;
    private $uuid_chave;

    public function __construct(int $uuid_id = null, string $uuid_chave = null){

        $this->uuid_id = $uuid_id;
        $this->uuid_chave = $uuid_chave;
    }

    protected function setUuidId(int $uuid):void{
        $this->uuid_id = $uuid;
    }

    protected function setUuidChave(string $uuid_chave):void{
        $this->uuid_chave = $uuid_chave;
    }

    public function getUuidChave():string{
        return $this->uuid_chave;
    }

    public function getUuidId():int{
        return $this->uuid_id;
    }

    private function geraNovaChave():void{
        $this->uuid_chave = Uuid::v4();
    }

    public function validaChave():bool{
        return Uuid::is_valid($this->getUuidChave());
    }

    public function salvaChave():UuidModel{

        $entitieUuid = new UuidEntitiesModel();

        $this->geraNovaChave();

        return $entitieUuid->newUuid($this->getUuidChave());
    }
}