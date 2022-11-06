<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Ajustetabelapessoa extends Migration
{
	public function up()
	{
		$this->forge->dropColumn('pessoa', 'pes_telefone');
		$this->forge->dropColumn('pessoa', 'pes_email');
	}

	public function down()
	{

		$this->forge->addColumn('pessoa', [
			'pes_telefone' => [
				'type' => 'varchar',
				'constraint' => '11',
				'null' => true,
			],
			'pes_email' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => true,
			],
		]);
	}
}
