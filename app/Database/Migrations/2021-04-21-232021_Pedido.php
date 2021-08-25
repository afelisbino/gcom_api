<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pedido extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'ped_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'ped_data' => [
				'type' => 'datetime',
				'null' => false,
			],
			'ped_vlr_total' => [
				'type' => 'decimal',
				'constraint' => '22,2',
				'null' => false,
				'default' => 0.00
			],
			'ped_status' => [
				'type' => 'enum',
				'constraint' => ['pendente', 'confirmado'],
				'null' => false,
				'default' => 'pendente'
			],
			'ped_forma_pag' => [
				'type' => 'enum',
				'constraint' => ['debito', 'credito'],
				'null' => false
			],
			'pes_id' => [
				'type' => 'int',
				'null' => false,
			],
			'cxa_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('ped_id');
		$this->forge->addForeignKey('cxa_id', 'caixa', 'cxa_id', 'NO ACTION', 'NO ACTION');
		$this->forge->addForeignKey('pes_id', 'pessoa', 'pes_id', 'NO ACTION', 'NO ACTION');
		
		$this->forge->createTable('pedido', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('pedido', true, true);
	}
}
