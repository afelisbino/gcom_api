<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Cartao extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'car_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'car_numero' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'car_validade' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'car_codigo' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'car_nome_impresso' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'car_tipo' => [
				'type' => 'enum',
				'constraint' => ['credito', 'debito'],
				'null' => false,
			]
		]);

		$this->forge->addUniqueKey('car_numero');
		$this->forge->addPrimaryKey('car_id');

		$this->forge->createTable('cartao', true, ['engine' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('cartao', true, true);
	}
}
