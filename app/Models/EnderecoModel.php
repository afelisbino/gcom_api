<?php

namespace App\Models;

use CodeIgniter\Model;

class EnderecoModel extends Model{

    protected $table = 'endereco';
    protected $primaryKey = 'end_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'end_logradouro',
        'end_bairro',
        'end_numero',
        'end_complemento',
        'end_cidade',
        'end_taxa_pagamento',
        'pes_id'
    ];
}