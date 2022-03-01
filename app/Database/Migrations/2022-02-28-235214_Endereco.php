<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Endereco extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'end_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'end_logradouro' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'end_bairro' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'end_complemento' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'end_cep' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'end_cidade' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'end_estado' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('end_id');
		$this->forge->createTable('endereco', true, ['engine' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('endereco', true, true);
	}
}
