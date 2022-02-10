<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Caixa extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'cxa_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'cxa_data_abertura' => [
				'type' => 'datetime',
				'null' => false,
			],
			'cxa_data_fechamento' => [
				'type' => 'datetime',
				'null' => true,
			],
			'cxa_status' => [
				'type' => 'enum',
				'constraint' => ['ativo', 'suspenso', 'fechado'],
				'null' => false,
				'default' => 'ativo'
			],
			'emp_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('cxa_id');
		$this->forge->addForeignKey('emp_id', 'empresa', 'emp_id', 'NO ACTION', 'NO ACTION');
		
		$this->forge->createTable('caixa', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('caixa', true, true);
	}
}
