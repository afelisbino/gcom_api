<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Saidaprodutoregistrovenda extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'rgv_id' => [
				'type' => 'int',
				'null' => false
			],
			'spr_id' => [
				'type' => 'int',
				'null' => false
			]
		]);

		$this->forge->addForeignKey('rgv_id', 'registro_venda', 'rgv_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('spr_id', 'saida_produto', 'spr_id', 'CASCADE', 'CASCADE');

		$this->forge->createTable('registro_venda_has_saida_produto', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('registro_venda_has_saida_produto', true, true);
	}
}
