<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

use function PHPSTORM_META\type;

class Endereconumero extends Migration
{
	public function up()
	{
		$this->forge->addColumn('endereco', [
			'end_numero' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false
			]
		]);
	}

	public function down()
	{
		$this->forge->dropColumn('endereco', 'end_numero');
	}
}
