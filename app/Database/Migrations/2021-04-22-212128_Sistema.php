<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Sistema extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'sis_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'sis_token' => [
				'type' => 'varchar',
				'constraint' => '45',
				'null' => false,
			],
			'sis_ativo' => [
				'type' => 'tinyint',
				'constraint' => '1',
				'null' => false,
				'default' => 1
			],
			'sis_atualizavel' => [
				'type' => 'tinyint',
				'constraint' => '1',
				'null' => false,
				'default' => 0
			],
			'sis_download_atualizacao' => [
				'type' => 'tinyint',
				'constraint' => '1',
				'null' => false,
				'default' => 0
			],
			'sis_tipo' => [
				'type' => 'enum',
				'constraint' => ['store', 'control'],
				'null' => false,
				'default' => 'control'
			],
			'emp_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('sis_id');
		$this->forge->addForeignKey('emp_id', 'empresa', 'emp_id', 'NO ACTION', 'NO ACTION');
		$this->forge->createTable('sistema', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('sistema', true, true);
	}
}
