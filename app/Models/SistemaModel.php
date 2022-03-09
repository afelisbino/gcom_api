<?php

namespace App\Models;

use App\Libraries\Uuid;
use CodeIgniter\Config\Services;
use CodeIgniter\Model;

class SistemaModel extends Model
{
    protected $table = 'sistema';
    protected $primaryKey = 'sis_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'sis_token',
        'sis_ativo',
        'sis_atualizavel',
        'sis_download_atualizacao',
        'sis_tipo',
        'emp_id'
    ];

    private $empresa;

    public function __construct()
    {
        helper('functions_helpers');
    }

    public function getSistema($token)
    {
        $this->join('empresa', 'empresa.emp_id = sistema.emp_id', 'left');
        $this->where(['sis_token' => $token]);

        return $this->get()->getRow();
    }

    public function novoSistema($doc, $nome)
    {
        $this->empresa = new EmpresaModel();

        $verificaEmpresa = $this->empresa->getCompany(['emp_doc' => Cryptography('encrypt', somenteNumeros($doc))]);

        if (empty($verificaEmpresa)) {
            $newCompany = $this->empresa->saveCompany(Cryptography('encrypt', somenteNumeros($doc)), $nome);
            $verificaEmpresa = $this->empresa->getCompany(['emp_key' => $newCompany['key']]);
        }

        $token = Uuid::v4();

        $insertSystem['sis_ativo'] = 1;
        $insertSystem['sis_atualizavel'] = 0;
        $insertSystem['sis_download_atualizacao'] = 0;
        $insertSystem['sis_tipo'] = 'control';
        $insertSystem['emp_id'] = $verificaEmpresa->emp_id;
        $insertSystem['sis_token'] = $token;

        if (!$this->save($insertSystem)) {
            log_message("error", "Erro ao criar codigo de acesso para o sistema!", ['error' => $this->error_log]);
            return ['status' => false, 'msg' => "Erro ao criar codigo de acesso para o sistema!", 'log' => log_message("info", "Acesso criado com sucesso!")];
        } else {
            return ['status' => true, 'msg' => "Acesso criado com sucesso!", 'Access-Token' => $token, 'log' => log_message("info", "Acesso criado com sucesso!")];
        }
    }

    public function validarTokenAcesso($accessToken): bool
    {
        $recuperaSistema = $this->getSistema($accessToken);

        if(empty($recuperaSistema)){
            return false;
        }
        else if($recuperaSistema->sis_ativo == 0){
            return false;
        }
        else{
            if(Uuid::is_valid($accessToken)){
                Services::session()->set('sistema', $recuperaSistema);
                return true;
            }
            else{
                return false;
            }
        }
    }
}
