<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PessoaAdicionaColunas extends Migration
{
	public function up()
	{
		$this->forge->addColumn('pessoa', [
			'pes_doc' => [
				'type' => 'VARCHAR',
				'constraint' => '255',
				'null' => true
			],
			'pes_tipo' => [
				'type' => 'ENUM',
				'constraint' => ['pf', 'pj'],
				'null' => true
			]
		]);
	}

	public function down()
	{
		$this->forge->dropColumn('pessoa', ['pes_tipo', 'pes_doc']);
	}
}
