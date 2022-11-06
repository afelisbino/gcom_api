<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Tabelaendereco extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'end_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true
			],
			'end_logradouro' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'end_bairro' => [
				'type' => 'varchar',
				'constraint' => 255,
				'null' => false,
			],
			'end_numero' => [
				'type' => 'varchar',
				'constraint' => 45,
				'null' => true,
			],
			'end_complemento' => [
				'type' => 'TEXT',
				'null' => true
			],
			'end_cidade' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => true
			],
			'end_taxa_pagamento' => [
				'type' => 'decimal',
				'constraint' => '3,2',
				'null' => false,
				'default' => 0.00
			],
			'pes_id' => [
				'type' => 'int',
				'null' => false
			],
		]);

		$this->forge->addPrimaryKey('end_id');
		$this->forge->addForeignKey('pes_id', 'pessoa', 'pes_id', 'CASCADE', 'CASCADE');
		$this->forge->createTable('endereco', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('endereco', true, true);
	}
}
