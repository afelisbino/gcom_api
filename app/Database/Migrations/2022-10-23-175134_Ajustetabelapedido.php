<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Ajustetabelapedido extends Migration
{
	public function up()
	{
		$this->forge->dropColumn('pedido', 'ped_forma_pag');
		$this->forge->dropColumn('pedido', 'cxa_id');
	}

	public function down()
	{

		$this->forge->addColumn('pedido', [
			'ped_forma_pag' => [
				'type' => 'enum',
				'constraint' => ['debito', 'credito'],
				'null' => false
			],
			'cxa_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);
	}
}
