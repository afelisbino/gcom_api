<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pedidosaidaproduto extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'ped_id' => [
				'type' => 'int',
				'null' => false
			],
			'spr_id' => [
				'type' => 'int',
				'null' => false
			]
		]);

		$this->forge->addForeignKey('ped_id', 'pedido', 'ped_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('spr_id', 'saida_produto', 'spr_id', 'CASCADE', 'CASCADE');

		$this->forge->createTable('pedido_has_saida_produto', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('pedido_has_saida_produto', true, true);
	}
}
