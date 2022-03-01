<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pessoaretiratelefone extends Migration
{
	public function up()
	{
		$this->forge->dropColumn('pessoa', 'pes_telefone');
	}

	public function down()
	{
		$this->forge->addColumn('pessoa', [
			'pes_telefone' => [
				'type' => 'varchar',
				'constraint' => '11',
				'null' => true,
			]
		]);
	}
}
