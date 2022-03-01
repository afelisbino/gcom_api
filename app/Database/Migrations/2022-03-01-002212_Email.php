<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Email extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'eml_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'eml_email' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('eml_id');
		$this->forge->addUniqueKey('eml_email');

		$this->forge->createTable('email', true, ['engine' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('email', true, true);
	}
}
