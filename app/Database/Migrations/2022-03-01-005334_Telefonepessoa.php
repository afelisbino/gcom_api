<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Telefonepessoa extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'tel_id' => [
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

		$this->forge->addPrimaryKey(['tel_id', 'pes_id', 'uuid_id']);

		$this->forge->addForeignKey('tel_id', 'telefone', 'tel_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('pes_id', 'pessoa', 'pes_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('uuid_id', 'uuid', 'uuid_id', 'CASCADE', 'CASCADE');

		$this->forge->createTable('telefone_pessoa', true, ['engine', 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('telefone_pessoa', true, true);
	}
}
