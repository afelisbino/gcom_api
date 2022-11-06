<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Cidade extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'cid_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'cid_nome' => [
				'type' => 'varchar',
				'constraint' => '50',
				'null' => false
			],
			'cid_ibge' => [
				'type' => 'varchar',
				'constraint' => '10',
				'null' => false
			]
		]);

		$this->forge->addPrimaryKey('cid_id');
		$this->forge->createTable('cidade', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('cidade', true, true);
	}
}
