<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Registrovenda extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'rgv_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'rgv_data' => [
				'type' => 'datetime',
				'null' => false,
			],
			'rgv_vlr_total' => [
				'type' => 'decimal',
				'constraint' => '22,2',
				'null' => false,
				'default' => 0.00
			],
			'rgv_fiado' => [
				'type' => 'TINYINT',
				'constraint' => '1',
				'null' => false,
				'default' => 0
			],
			'rgv_status' => [
				'type' => 'enum',
				'constraint' => ['aberto', 'finalizado'],
				'null' => false,
				'default' => 'aberto'	
			],
			'pes_id' => [
				'type' => 'int',
				'null' => true,
			],
			'cxa_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('rgv_id');
		$this->forge->addForeignKey('cxa_id', 'caixa', 'cxa_id', 'NO ACTION', 'NO ACTION');
		$this->forge->addForeignKey('pes_id', 'pessoa', 'pes_id', 'NO ACTION', 'NO ACTION');
		
		$this->forge->createTable('registro_venda', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('registro_venda', true, true);
	}
}
