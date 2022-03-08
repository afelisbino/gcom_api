<?php

use App\Entities\Cartao\Cartao;
use App\Entities\Pessoa\Pessoa;
use App\Entities\Uuid\Uuid;
use CodeIgniter\Model;

class CartaoPessoaModel extends Model{

    protected $table = 'cartao_pessoa';
    protected $primaryKey = 'car_id';
    protected $allowedFields = [
        'pes_id',
        'uuid_id'
    ];

    protected $returnType = 'array';

    public function newPeopleCard(Cartao $cartao, Pessoa $pessoa, Uuid $uuid):bool{

        $insert['car_id'] = $cartao->getCarId();
        $insert['pes_id'] = $pessoa->getPesId();
        $insert['uuid_id'] = $uuid->getUuidId();

        return $this->save($insert);
    }

    public function deletePeopleCard(int $car_id):bool{

        return $this->delete($car_id, true);
    }
}