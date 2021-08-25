<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Historicosaidaproduto extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'hsp_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'hsp_msg' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => true,
			],
			'hsp_data' => [
				'type' => 'datetime',
				'null' => false,
			],
			'hsp_origem_registro' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => true,
			],
			'hsp_tipo' => [
				'type' => 'enum',
				'constraint' => ['entrada', 'saida'],
				'null' => false,
				'default' => 'entrada'
			],
			'hsp_qtd_registro' => [
				'type' => 'int',
				'null' => false,
				'default' => 0
			],
			'hsp_qtd_antigo' => [
				'type' => 'int',
				'null' => false,
				'default' => 0
			],
			'hsp_qtd_atual' => [
				'type' => 'int',
				'null' => false,
				'default' => 0
			],
			'est_id' => [
				'type' => 'int',
				'null' => false,
			],
		]);

		$this->forge->addPrimaryKey('hsp_id');
		$this->forge->addForeignKey('est_id', 'estoque', 'est_id', 'NO ACTION', 'NO ACTION');
		
		$this->forge->createTable('historico_saida_produto', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('historico_saida_produto', true, true);
	}
}
