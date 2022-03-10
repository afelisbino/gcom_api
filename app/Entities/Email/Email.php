<?php

namespace App\Entities\Email;

use App\Entities\Pessoa\Cliente;
use App\Entities\Uuid\Uuid;
use App\Models\EmailModel;
use App\Models\EmailPessoaModel;

class Email
{

    private $eml_id;
    private $eml_email;

    public function __construct(int $eml_id = null, string $eml_email = null)
    {

        $this->eml_id = $eml_id;
        $this->eml_email = $eml_email;

        helper('functions_helpers');
    }

    public function setEmlId(int $eml_id): void
    {
        $this->eml_id = $eml_id;
    }

    public function setEmlEmail(string $eml_email): void
    {
        $this->eml_email = Cryptography('encrypt', $eml_email);
    }

    public function getEmlId()
    {
        return $this->eml_id;
    }

    public function getEmlEmail()
    {
        return $this->eml_email;
    }

    public function salvarEmail(Email $email, Cliente $cliente, Uuid $uuid): array
    {

        if (!valid_email($email->getEmlEmail())) {
            return ['status' => false, 'msg' => 'Email inválido'];
        }

        $this->setEmlEmail($email->getEmlEmail());

        $emailModel = new EmailModel();

        $verificaExistenciaEmail = $emailModel->getEmail(['eml_email' => $this->getEmlEmail()]);

        if(!empty($verificaExistenciaEmail->getEmlEmail())){
            return ['status' => false, 'msg' => 'Email já cadastrado'];
        }

        $salvaEmail = $emailModel->newEmail($this);

        if ($salvaEmail) {

            $emailCliente = new EmailPessoaModel();

            $this->setEmlId($emailModel->getInsertID());
            $salvaEmailCliente = $emailCliente->newPeopleEmail($this, $cliente, $uuid);

            if($salvaEmailCliente){
                return ['status' => true, 'msg' => 'Email salvo com sucesso!'];
            }
            else{
                return ['status' => false, 'msg' => "Falha ao salvar email"];
            }            
        } else {
            return ['status' => false, 'msg' => "Falha ao salvar email"];
        }
    }

    public function alteraEmail(Email $email): array
    {
        if (!valid_email($email->getEmlEmail())) {
            return ['status' => false, 'msg' => 'Email inválido'];
        }

        $emailModel = new EmailModel();

        $this->setEmlEmail($email->getEmlEmail());
        $this->setEmlId($email->getEmlId());

        $verificaExistenciaEmail = $emailModel->getEmail(['eml_email' => $this->getEmlEmail()]);

        if(!empty($verificaExistenciaEmail->getEmlEmail())){
            return ['status' => false, 'msg' => 'Email já cadastrado'];
        }

        $alteraEmail = $emailModel->updateEmail($this);

        if ($alteraEmail) {
            return ['status' => true, 'msg' => 'Email atualizado com sucesso!'];
        } else {
            return ['status' => false, 'msg' => "Falha ao atualizar email"];
        }
    }

    public function excluirEmail(int $eml_id):array{
        
        $emailModel = new EmailModel();

        $emailModel->deleteEmail($eml_id);

        return ['status' => true, 'msg' => 'Email excluido com sucesso!'];
    }

    public function buscarEmail(int $eml_id, int $pes_id):Email{
        $emailModel = new EmailModel();

        return $emailModel->getEmail(['email.eml_id' => $eml_id, 'pes_id' => $pes_id]);
    }

    public function listarEmail(int $pes_id):array{

        $emailPessoaModel = new EmailPessoaModel();

        return $emailPessoaModel->listPeopleEmail($pes_id);
    }
}
