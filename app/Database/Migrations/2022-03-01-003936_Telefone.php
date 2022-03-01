<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Telefone extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'tel_id' => [
				'type' => 'INT',
				'null' => false,
				'auto_increment' => false,
			],
			'tel_ddd' => [
				'type' => 'VARCHAR',
				'constraint' => '255',
				'null' => false,
			],
			'tel_numero' => [
				'type' => 'VARCHAR',
				'constraint' => '255',
				'null' => false,
			],
			'tel_tipo' => [
				'type' => 'ENUM',
				'constraint' => ['fixo', 'movel'],
				'null' => false,
				'default' => 'movel'
			],
			'tel_whatsapp' => [
				'type' => 'TINYINT',
				'constraint' => '1',
				'null' => false,
				'default' => 0
			]
		]);

		$this->forge->addPrimaryKey('tel_id');
		$this->forge->addUniqueKey('tel_numero');

		$this->forge->createTable('telefone', true, ['engine' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('telefone', true, true);
	}
}
