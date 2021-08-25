<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Fornecedor extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'frn_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true
			],
			'frn_nome' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => false
			],
			'frn_doc' => [
				'type' => 'varchar',
				'constraint' => '14',
				'null' => true,
			],
			'emp_id' => [
				'type' => 'int',
				'null' => true,
			]
		]);

		$this->forge->addPrimaryKey('frn_id');
		$this->forge->addForeignKey('emp_id', 'empresa', 'emp_id', 'NO ACTION', 'NO ACTION');
		$this->forge->createTable('fornecedor', true, ['ENGINE' => 'InnoDB']);

	}

	public function down()
	{
		$this->forge->dropTable('fornecedor', true, true);
	}
}
