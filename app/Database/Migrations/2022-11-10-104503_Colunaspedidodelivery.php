<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Colunaspedidodelivery extends Migration
{
	public function up()
	{
		$this->forge->addColumn('pedido', [
			'ped_sequencia_delivery' => [
				'type' => 'int',
				'constraint' => 3,
				'null' => true
			],
			'ped_troco_delivery' => [
				'type' => 'decimal',
				'constraint' => '22,2',
				'null' => true
			]
		]);
	}

	public function down()
	{
		$this->forge->dropColumn('pedido', 'ped_sequencia_delivery');
		$this->forge->dropColumn('pedido', 'ped_troco_delivery');
	}
}
