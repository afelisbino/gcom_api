<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Cartaopessoa extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'car_id' => [
				'type' => 'int',
				'null' => false
			],
			'pes_id' => [
				'type' => 'int',
				'null' => false
			],
			'uuid_id' => [
				'type' => 'int',
				'null' => false
			]
		]);

		$this->forge->addPrimaryKey(['car_id', 'pes_id', 'uuid_id']);

		$this->forge->addForeignKey('car_id', 'cartao', 'car_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('pes_id', 'pessoa', 'pes_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('uuid_id', 'uuid', 'uuid_id', 'CASCADE', 'CASCADE');

		$this->forge->createTable('cartao_pessoa', true, ['engine', 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('cartao_pessoa', true, true);
	}
}
