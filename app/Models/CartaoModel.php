<?php

namespace App\Models;

use App\Entities\Cartao\Cartao;
use CodeIgniter\Model;

class CartaoModel extends Model{

    protected $table = 'cartao'; 
    protected $primaryKey = 'car_id';
    protected $allowedFields = [
        'car_numero',
        'car_codigo',
        'car_validade',
        'car_nome_impresso',
        'car_tipo'
    ];

    protected $returnType = 'array';

    public function isDuplicado(string $car_numero):bool{

        $this->where('car_numero', $car_numero);

        $verificaCartaoDuplicado = $this->get()->getRow();

        return empty($verificaCartaoDuplicado) ? false : true;
    }

    public function newCard(Cartao $cartao):bool{

        $insert['car_numero'] = $cartao->getCarNumero();
        $insert['car_nome_impresso'] = $cartao->getCarNome();
        $insert['car_codigo'] = $cartao->getCarCodSeguranca();
        $insert['car_validade'] = $cartao->getCarValidade();
        $insert['car_tipo'] = $cartao->getCarTipo();

        return $this->save($insert);
    }

    public function getCard(array $where):Cartao{

        $this->join('cartao_pessoa', 'cartao_pessoa.car_id = cartao.car_id', 'inner');
        $this->where($where);

        $result = $this->get()->getRow();

        if(empty($result)){
            return new Cartao(
                $result->car_id, 
                $result->car_numero, 
                $result->car_validade, 
                $result->car_codigo, 
                $result->car_nome_impresso, 
                $result->car_tipo
            );
        }
        else{
            return new Cartao();
        }
    }

    public function getListCard(array $where):array{

        $this->join('cartao_pessoa', 'cartao_pessoa.car_id = cartao.car_id', 'inner');
        $this->where($where);

        $result = $this->get()->getResultArray();

        if(!empty($result)){
            $l = 0;
            $resp = [];

            foreach($result as $cartao){

                $resp[$l] = new Cartao(
                    $cartao['car_id'], 
                    $cartao['car_numero'], 
                    $cartao['car_validade'], 
                    $cartao['car_codigo'], 
                    $cartao['car_nome_impresso'], 
                    $cartao['car_tipo']
                );

                $l++;
            }

            return $resp;
        }
        else{
            return array();
        }
    }
}