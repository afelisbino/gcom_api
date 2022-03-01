<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Emailpessoa extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'eml_id' => [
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

		$this->forge->addPrimaryKey(['eml_id', 'pes_id', 'uuid_id']);

		$this->forge->addForeignKey('eml_id', 'email', 'eml_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('pes_id', 'pessoa', 'pes_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('uuid_id', 'uuid', 'uuid_id', 'CASCADE', 'CASCADE');

		$this->forge->createTable('email_pessoa', true, ['engine', 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('email_pessoa', true, true);
	}
}
