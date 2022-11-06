<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Empresa extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'emp_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'emp_doc' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'emp_nome' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => false,
			],
			'emp_ativo' => [
				'type' => 'tinyint',
				'constraint' => '1',
				'null' => false,
				'default' => '1'
			],
			'emp_key' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('emp_id');
		$this->forge->createTable('empresa', true, ['Engine' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('empresa', true, true);
	}
}
