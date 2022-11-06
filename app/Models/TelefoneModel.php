<?php

namespace App\Models;

use CodeIgniter\Model;

class TelefoneModel extends Model{

    protected $table = 'telefone';
    protected $primaryKey = 'tel_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'tel_numero',
        'pes_id'
    ];
}