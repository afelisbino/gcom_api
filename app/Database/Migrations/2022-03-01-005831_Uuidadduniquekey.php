<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Uuidadduniquekey extends Migration
{
	public function up()
	{
		$this->forge->modifyColumn('uuid', [
			'uuid_chave' => [
				'type' => 'VARCHAR',
				'constraint' => '255',
				'unique' => true,
				'null' => false
			]
		]);
	}

	public function down()
	{
		$this->forge->modifyColumn('uuid', [
			'uuid_chave' => [
				'type' => 'VARCHAR',
				'constraint' => '255',
				'unique' => false,
				'null' => false
			]
		]);
	}
}
