<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Tabelatelefone extends Migration
{
	public function up()
	{

		$this->forge->addField([
			'tel_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true
			],
			'tel_numero' => [
				'type' => 'varchar',
				'constraint' => 255,
				'null' => false
			],
			'pes_id' => [
				'type' => 'int',
				'null' => false
			],
		]);
		$this->forge->addPrimaryKey('tel_id');
		$this->forge->addUniqueKey('tel_numero');
		$this->forge->addForeignKey('pes_id', 'pessoa', 'pes_id', 'CASCADE', 'CASCADE');
		$this->forge->createTable('telefone', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('telefone', true, true);
	}
}
