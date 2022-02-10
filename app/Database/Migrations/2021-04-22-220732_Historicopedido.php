<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Historicopedido extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'hpd_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'hpd_msg' => [
				'type' => 'text',
				'null' => false
			],
			'hpd_data' => [
				'type' => 'datetime',
				'null' => false,
			],
			'ped_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('hpd_id');
		$this->forge->addForeignKey('ped_id', 'pedido', 'ped_id', 'NO ACTION', 'NO ACTION');
		$this->forge->createTable('historico_pedido', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('historico_pedido', true, true);
	}
}
