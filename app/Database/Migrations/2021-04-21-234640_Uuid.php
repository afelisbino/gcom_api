<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Uuid extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'uuid_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'uuid_chave' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => true,
			]
		]);

		$this->forge->addPrimaryKey('uuid_id');

		$this->forge->createTable('uuid', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('uuid', true, true);
	}
}
