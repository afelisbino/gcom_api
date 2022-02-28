<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Descontovenda extends Migration
{
	public function up()
	{
		$this->forge->addColumn('registro_venda', [
			'rgv_desconto' => [
				'type' => 'decimal',
				'constraint' => '22,2',
				'null' => false,
				'default' => 0,
			]
		]);
	}

	public function down()
	{
		$this->forge->dropColumn('registro_venda', 'rgv_desconto');
	}
}
