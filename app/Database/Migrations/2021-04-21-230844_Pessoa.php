<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pessoa extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'pes_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'pes_nome' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => false,
			],
			'pes_telefone' => [
				'type' => 'varchar',
				'constraint' => '11',
				'null' => true,
			],
			'pes_email' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => true,
			],
			'emp_id' => [
				'type' => 'integer',
				'null' => false,
			],
		]);

		$this->forge->addForeignKey("emp_id", "empresa", "emp_id", "CASCADE", "NO ACTION");
		$this->forge->addPrimaryKey('pes_id');
		$this->forge->createTable('pessoa', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('pessoa', true, true);
	}
}
