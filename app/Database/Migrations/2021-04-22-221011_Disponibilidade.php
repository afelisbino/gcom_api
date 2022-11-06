<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Disponibilidade extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'disp_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'cid_id' => [
				'type' => 'int',
				'null' => false,
			],
			'sis_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('disp_id');
		$this->forge->addForeignKey('cid_id', 'cidade', 'cid_id', 'NO ACTION', 'NO ACTION');
		$this->forge->addForeignKey('sis_id', 'sistema', 'sis_id', 'NO ACTION', 'NO ACTION');
		$this->forge->createTable('disponibilidade', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('disponibilidade', true, true);
	}
}
