<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Createchaveestrangeiraempresa extends Migration
{
	public function up()
	{
		$this->forge->addForeignKey('emp_id', 'empresa', 'emp_id', 'CASCADE', 'CASCADE');
	}

	public function down()
	{
		$this->forge->dropForeignKey('pedido', 'emp_id');
	}
}
