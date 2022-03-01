<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pedidoaddnewstatus extends Migration
{
	public function up()
	{
		$this->forge->modifyColumn('pedido', [
			'ped_status' => [
				'type' => 'ENUM',
				'constraint' => ['pendente', 'confirmado', 'cancelado', 'aguardando_pagamento', 'pagamento_aprovado', 'recusado'],
				'null' => false,
				'default' => 'pendente'
			]
		]);
	}

	public function down()
	{
		$this->forge->modifyColumn('pedido', [
			'ped_status' => [
				'type' => 'ENUM',
				'constraint' => ['pendente', 'confirmado'],
				'null' => false,
				'default' => 'pendente'
			]
		]);
	}
}
