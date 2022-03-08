<?php

namespace App\Entities\Telefone;

use App\Models\TelefoneModel;
use TelefonePessoaModel;

class Telefone{

    private $tel_id;
    private $tel_numero;
    private $tel_ddd;
    private $tel_tipo;
    private $tel_whatsapp;

    public function __construct(int $tel_id = null, $tel_numero = null, string $tel_ddd = null, string $tel_tipo = null, bool $tel_whatsapp = false){

        $this->tel_id = $tel_id;
        $this->tel_numero = $tel_numero;
        $this->tel_ddd = $tel_ddd;
        $this->tel_tipo = $tel_tipo;
        $this->tel_whatsapp = $tel_whatsapp;

        helper('functions_helpers');
    }

    public function setTelId(int $tel_id):void{
        $this->tel_id = $tel_id;
    }

    public function setTelNumero(string $tel_numero):void{
        $this->tel_numero = Cryptography('encrypt', somenteNumeros($tel_numero));
    }

    public function setTelDDD(string $tel_ddd):void{
        $this->tel_ddd = Cryptography('encrypt', $tel_ddd);
    }

    public function setTelTipo(string $tel_tipo):void{
        $this->tel_tipo = Cryptography('encrypt', $tel_tipo);
    }

    public function setTelWhatsApp(bool $tel_whatsapp):void{
        $this->tel_whatsapp = $tel_whatsapp;
    }

    public function getTelId():int{
        return $this->tel_id;
    }

    public function getTelNumero():string{
        return $this->tel_numero;
    }

    public function getTelDDD():string{
        return $this->tel_ddd;
    }

    public function getTelTipo():string{
        return $this->tel_tipo;
    }

    public function getTelWhatsApp():bool{
        return $this->tel_whatsapp;
    }

    public function salvarTelefone(Telefone $telefone):array{

        $this->setTelNumero($telefone->getTelNumero());
        $this->setTelDDD($telefone->getTelDDD());
        $this->setTelTipo($telefone->getTelTipo());
        $this->setTelWhatsApp($telefone->getTelWhatsApp());

        $telefoneModel = new TelefoneModel();

        $salvaTelefone = $telefoneModel->newPhone($this);

        if($salvaTelefone){
            return ['status' => true, 'msg' => "Telefone salvo com sucesso!"];
        }
        else{
            return ['status' => false, 'msg' => "Falha ao salvar novo telefone!"];
        }
    }

    public function alterarTelefone(Telefone $telefone):array{
        
        $this->setTelId($telefone->getTelId());
        $this->setTelNumero($telefone->getTelNumero());
        $this->setTelDDD($telefone->getTelDDD());
        $this->setTelTipo($telefone->getTelTipo());
        $this->setTelWhatsApp($telefone->getTelWhatsApp());

        $telefoneModel = new TelefoneModel();

        $alteraTelefone = $telefoneModel->updatePhone($this);

        if($alteraTelefone){
            return ['status' => true, 'msg' => "Telefone alterado com sucesso!"];
        }
        else{
            return ['status' => false, 'msg' => "Falha ao alterar telefone!"];
        }
    }

    public function excluirTelefone(int $tel_id){

        $telefoneModel = new TelefoneModel();

        $excluiTelefone = $telefoneModel->deletePhone($tel_id);

        if($excluiTelefone){
            return ['status' => true, 'msg' => "Telefone excluido com sucesso!"];
        }
        else{
            return ['status' => false, 'msg' => "Falha ao excluir telefone!"];
        }
    }

    public function buscarTelefone(int $tel_id):Telefone{

        $telefoneModel = new TelefoneModel();

        $buscaTelefone = $telefoneModel->getPhone($tel_id);
        
        if(empty($buscaTelefone->getTelId())){
            return $buscaTelefone;
        }
        else{
            return new Telefone(
                $buscaTelefone->getTelId(),
                mascara_telefone(Cryptography('decrypt', $buscaTelefone->getTelNumero())),
                Cryptography('decrypt', $buscaTelefone->getTelDDD()),
                Cryptography('decrypt', $buscaTelefone->getTelTipo()),
                $buscaTelefone->getTelWhatsApp()
            );
        }
    }

    public function listarTelefone(int $pes_id):array{
        $telefonePessoaModel = new TelefonePessoaModel();
        
        $listaTelefonePessoa = $telefonePessoaModel->listPeoplePhone($pes_id);

        $resp = [];
        $i = 0;
        
        foreach ($listaTelefonePessoa as $telefone) {
            $resp[$i] = new Telefone(
                $telefone->getTelId(),
                mascara_telefone(Cryptography('decrypt', $telefone->getTelNumero())),
                Cryptography('decrypt', $telefone->getTelDDD()),
                Cryptography('decrypt', $telefone->getTelTipo()),
                $telefone->getTelWhatsApp()
            );

            $i ++;
        }

        return $resp;
    }
}