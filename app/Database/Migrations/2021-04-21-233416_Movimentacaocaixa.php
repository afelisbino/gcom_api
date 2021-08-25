<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Movimentacaocaixa extends Migration{
	public function up()
	{
		$this->forge->addField([
			'hcx_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'hcx_data' => [
				'type' => 'datetime',
				'null' => false,
			],
			'hcx_vlr' => [
				'type' => 'decimal',
				'constraint' => '22,2',
				'null' => false,
				'default' => 0.00
			],
			'hcx_tipo' => [
				'type' => 'enum',
				'constraint' => ['entrada', 'saida'],
				'null' => false,
				'default' => 'entrada'
			],
			'hcx_msg' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => true,
			],
			'cxa_id' => [
				'type' => 'int',
				'null' => false,
			],
			'emp_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('hcx_id');
		$this->forge->addForeignKey('cxa_id', 'caixa', 'cxa_id', 'NO ACTION', 'NO ACTION');
		$this->forge->addForeignKey('emp_id', 'empresa', 'emp_id', 'NO ACTION', 'NO ACTION');
		
		$this->forge->createTable('movimentacao_caixa', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('movimentacao_caixa', true, true);
	}
}
