<?php

namespace App\Entities\Telefone;

use App\Entities\Pessoa\Cliente;
use App\Entities\Uuid\Uuid;
use App\Models\TelefoneModel;
use App\Models\TelefonePessoaModel;

class Telefone{

    private $tel_id;
    private $tel_numero;
    private $tel_ddd;
    private $tel_tipo;
    private $tel_whatsapp;

    public function __construct($tel_id = null, string $tel_numero = null, string $tel_ddd = null, string $tel_tipo = null, bool $tel_whatsapp = false){

        $this->tel_id = $tel_id;
        $this->tel_numero = $tel_numero;
        $this->tel_ddd = $tel_ddd;
        $this->tel_tipo = $tel_tipo;
        $this->tel_whatsapp = $tel_whatsapp;

        helper('functions_helpers');
    }

    public function setTelId($tel_id):void{
        $this->tel_id = $tel_id;
    }

    public function setTelNumero(string $tel_numero):void{
        $this->tel_numero = Cryptography('encrypt', somenteNumeros($tel_numero));
    }

    public function setTelDDD(string $tel_ddd):void{
        $this->tel_ddd = Cryptography('encrypt', $tel_ddd);
    }

    public function setTelTipo(string $tel_tipo):void{
        $this->tel_tipo = $tel_tipo;
    }

    public function setTelWhatsApp(bool $tel_whatsapp):void{
        $this->tel_whatsapp = $tel_whatsapp;
    }

    public function getTelId(){
        return $this->tel_id;
    }

    public function getTelNumero(){
        return $this->tel_numero;
    }

    public function getTelDDD(){
        return $this->tel_ddd;
    }

    public function getTelTipo(){
        return $this->tel_tipo;
    }

    public function getTelWhatsApp():bool{
        return $this->tel_whatsapp;
    }

    public function salvarTelefone(Telefone $telefone, Cliente $cliente, Uuid $uuid):array{

        $this->setTelNumero(somenteNumeros($telefone->getTelNumero()));
        $this->setTelDDD($telefone->getTelDDD());
        $this->setTelTipo($telefone->getTelTipo());
        $this->setTelWhatsApp($telefone->getTelWhatsApp());

        $telefoneModel = new TelefoneModel();

        $salvaTelefone = $telefoneModel->newPhone($this);

        if($salvaTelefone){

            $telefonePessoaModel = new TelefonePessoaModel();

            $this->setTelId($telefoneModel->getInsertID());

            $salvaTelefonePessoa = $telefonePessoaModel->newPeoplePhone($this, $cliente, $uuid);

            if($salvaTelefonePessoa){
                return ['status' => true, 'msg' => "Telefone salvo com sucesso!"];
            }
            else{
                return ['status' => false, 'msg' => "Falha ao salvar novo telefone!"];
            }
        }
        else{
            return ['status' => false, 'msg' => "Falha ao salvar novo telefone!"];
        }
    }

    public function alterarTelefone(Telefone $telefone):array{
        
        $this->setTelId($telefone->getTelId());
        $this->setTelNumero(somenteNumeros($telefone->getTelNumero()));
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

        $telefonePessoaModel = new TelefonePessoaModel();

        $telefonePessoaModel->deletePeoplePhone($tel_id);

        return ['status' => true, 'msg' => "Telefone excluido com sucesso!"];
    }

    public function buscarTelefone(int $tel_id):array{

        $telefoneModel = new TelefoneModel();

        $buscaTelefone = $telefoneModel->getPhone($tel_id);
        
        if(empty($buscaTelefone->getTelId())){
            $resp['status'] = false;
            $resp['msg'] = "Telefone não encontrado";
        }
        else{
            $resp['status'] = true;
            $resp['data'] = [
                'tel_id' => Cryptography('encrypt', $buscaTelefone->getTelId()),
                'tel_numero' => ($buscaTelefone->getTelTipo() == 'movel') ? mascara_celular(Cryptography('decrypt',$buscaTelefone->getTelNumero())) : mascara_telefone(Cryptography('decrypt', $buscaTelefone->getTelNumero())),
                'tel_ddd' => Cryptography('decrypt', $buscaTelefone->getTelDDD()),
                'tel_tipo' => $buscaTelefone->getTelTipo(),
                'tel_whatsapp' => $buscaTelefone->getTelWhatsApp()
            ];
        }

        return $resp;
    }

    public function listarTelefone(int $pes_id):array{
        $telefonePessoaModel = new TelefonePessoaModel();
        
        $listaTelefonePessoa = $telefonePessoaModel->listPeoplePhone($pes_id);

        if(empty($listaTelefonePessoa)){
            $resp['status'] = false;
            $resp['msg'] = "Nenhum telefone encontrado";
        }
        else{
            $resp['status'] = true;
            $l = 0;
            
            foreach ($listaTelefonePessoa as $telefone) {
                $resp['data'][$l]['tel_id'] = Cryptography('encrypt', $telefone->getTelId());
                $resp['data'][$l]['tel_numero'] = ($telefone->getTelTipo() == 'movel') ? mascara_celular(Cryptography('decrypt',$telefone->getTelNumero())) : mascara_telefone(Cryptography('decrypt', $telefone->getTelNumero()));            
                $resp['data'][$l]['tel_ddd'] = Cryptography('decrypt', $telefone->getTelDDD());
                $resp['data'][$l]['tel_tipo'] = $telefone->getTelTipo();
                $resp['data'][$l]['tel_whatsapp'] = $telefone->getTelWhatsApp();

                $l ++;
            }
        }

        return $resp;
    }
}