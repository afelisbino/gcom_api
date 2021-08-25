<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Usuariocliente extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'ucl_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'ucl_usuario' => [
				'type' => 'varchar',
				'constraint' => '45',
				'null' => false,
			],
			'ucl_senha' => [
				'type' => 'varchar',
				'constraint' => '45',
				'null' => false,
			],
			'uuid_id' => [
				'type' => 'int',
				'null' => false,
			],
			'emp_id' => [
				'type' => 'int',
				'null' => false,
			],
			'pes_id' => [
				'type' => 'int',
				'null' => false,
			],
		]);

		$this->forge->addPrimaryKey('ucl_id');
		$this->forge->addForeignKey('uuid_id', 'uuid', 'uuid_id', 'NO ACTION', 'NO ACTION');
		$this->forge->addForeignKey('emp_id', 'empresa', 'emp_id', 'NO ACTION', 'NO ACTION');
		$this->forge->addForeignKey('pes_id', 'pessoa', 'pes_id', 'NO ACTION', 'NO ACTION');
		
		$this->forge->createTable('usuario_cliente', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('usuario_cliente', true, true);
	}
}
