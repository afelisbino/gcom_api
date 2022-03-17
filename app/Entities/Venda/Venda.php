<?php 

namespace App\Entities\Venda;

class Venda {

    private $ven_id;
    private $ven_data;
    private $ven_total;
    private $ven_status;

    public function __construct($ven_id = null, $ven_data = null, float $ven_total = 0.0, string $ven_status = null){

        $this->ven_id = $ven_id;
        $this->ven_data = $ven_data;
        $this->ven_total = $ven_total;
        $this->ven_status = $ven_status;

        helper('functions_helpers');
    }

    public function setVenId($ven_id):void{
        $this->ven_id = $ven_id;
    }

    public function setVenData($ven_data):void{
        $this->ven_data = $ven_data;
    }

    public function setVenTotal(float $ven_total):void{
        $this->ven_total = $ven_total;
    }

    public function setVenStatus(string $ven_status):void{
        $this->ven_status = $ven_status;
    }

    public function getVenId(){
        return $this->ven_id;
    }

    public function getVenData(){
        return $this->ven_data;
    }

    public function getVenTotal():float{
        return $this->ven_total;
    }

    public function getVenStatus():string{
        return $this->ven_status;
    }
}