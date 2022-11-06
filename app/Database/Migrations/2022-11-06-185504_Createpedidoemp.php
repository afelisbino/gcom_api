<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Createpedidoemp extends Migration
{
	public function up()
	{
		$this->forge->addColumn("pedido", [
			"emp_id" => [
				'type' => 'int',
				"null" => false
			]
		]);
	}

	public function down()
	{
		$this->forge->dropColumn('pedido', 'emp_id');
	}
}
