<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Vendas extends Migration
{
	public function up()
	{
		$this->forge->addColumn("registro_venda", [
			"rgv_codigo" => [
				"type" => "varchar",
				"constraint" => "250",
				"null" => true,
				"default" => null,
			],
			"rgv_forma_pag" => [
				"type" => "enum",
				"constraint" => ['dinheiro', 'debito', 'credito'],
				"null" => false,
				"default" => 'dinheiro'
			]
		]);
	}

	public function down()
	{
		$this->forge->dropColumn("registro_venda", "rgv_codigo");
		$this->forge->dropColumn("registro_venda", "rgv_forma_pag");
	}
}
