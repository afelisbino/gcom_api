<?php

namespace App\Entities\Email;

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
        $this->eml_email = $eml_email;
    }

    public function getEmlId(): int
    {
        return $this->eml_id;
    }

    public function getEmlEmail(): string
    {
        return $this->eml_email;
    }

    public function salvarEmail(Email $email): array
    {

        if (!valid_email($email->getEmlEmail())) {
            return ['status' => false, 'msg' => 'Email inválido'];
        }

        $emailModel = new EmailModel();

        $salvaEmail = $emailModel->newEmail($email);

        if ($salvaEmail) {
            return ['status' => true, 'msg' => 'Email salvo com sucesso!'];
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

        $alteraEmail = $emailModel->updateEmail($email);

        if ($alteraEmail) {
            return ['status' => true, 'msg' => 'Email atualizado com sucesso!'];
        } else {
            return ['status' => false, 'msg' => "Falha ao atualizar email"];
        }
    }

    public function excluirEmail(int $eml_id):array{
        
        $emailPessoaModel = new EmailPessoaModel();

        $excluirEmail = $emailPessoaModel->deletePeopleEmail($eml_id);

        if($excluirEmail){
            return ['status' => true, 'msg' => 'Email excluido com sucesso!'];
        } else {
            return ['status' => false, 'msg' => "Falha ao excluir email"];
        }
    }

    public function buscarEmail(int $eml_id):Email{
        $emailModel = new EmailModel();

        return $emailModel->getEmail(['eml_id' => $eml_id]);
    }

    public function listarEmail(int $pes_id):array{

        $emailPessoaModel = new EmailPessoaModel();

        return $emailPessoaModel->listaEmail($pes_id);
    }
}
