<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Configuracao extends Migration
{
	public function up()
	{
		$this->forge->addColumn('configuracao', [
			'conf_sis_pagamento' => [
				'type' => 'ENUM',
				'constraint' => ['getnet', 'mercadopago', 'nenhum'],
				'null' => false,
				'default' => 'nenhum'
			]
		]);
	}

	public function down()
	{
		$this->forge->dropColumn('configuracao', 'conf_sis_pagamento');
	}
}
