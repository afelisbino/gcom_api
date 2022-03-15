<?php
namespace App\Models;

use App\Entities\Cartao\Cartao;
use App\Entities\Pessoa\Pessoa;
use App\Entities\Uuid\Uuid;
use CodeIgniter\Model;

class CartaoPessoaModel extends Model{

    protected $table = 'cartao_pessoa';
    protected $allowedFields = [
        'car_id',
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

    public function deletePeopleCard(int $car_id, int $pes_id){

        $this->where('pes_id', $pes_id);
        $this->where('car_id', $car_id);

        $this->delete();
    }
}