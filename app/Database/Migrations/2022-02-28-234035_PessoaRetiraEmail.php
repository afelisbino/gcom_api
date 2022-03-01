<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PessoaRetiraEmail extends Migration
{
	public function up()
	{
		$this->forge->dropColumn('pessoa', 'pes_email');
	}

	public function down()
	{
		$this->forge->addColumn('pessoa', [
			'pes_email' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => true,
			]
		]);
	}
}
