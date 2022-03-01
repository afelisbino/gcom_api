<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnderecoPessoa extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'end_id' => [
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

		$this->forge->addPrimaryKey(['end_id', 'pes_id', 'uuid_id']);

		$this->forge->addForeignKey('end_id', 'endereco', 'end_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('pes_id', 'pessoa', 'pes_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('uuid_id', 'uuid', 'uuid_id', 'CASCADE', 'CASCADE');

		$this->forge->createTable('endereco_pessoa', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('endereco_pessoa', true, true);
	}
}
