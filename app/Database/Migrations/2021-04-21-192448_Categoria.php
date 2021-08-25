<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Categoria extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'cat_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'cat_nome' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => false,
			],
			'emp_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('cat_id');
		$this->forge->addForeignKey('emp_id', 'empresa', 'emp_id', 'NO ACTION', 'NO ACTION');
		$this->forge->createTable('categoria', true, ['Engine' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('categoria', true, true);
	}
}
