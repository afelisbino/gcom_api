<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Usuariofuncionario extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'fun_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'fun_usuario' => [
				'type' => 'varchar',
				'constraint' => '45',
				'null' => false,
			],
			'fun_senha' => [
				'type' => 'varchar',
				'constraint' => '45',
				'null' => false,
			],
			'fun_ativo' => [
				'type' => 'tinyint',
				'constraint' => '1',
				'null' => false,
				'default' => 1
			],
			'fun_administrador' => [
				'type' => 'tinyint',
				'constraint' => '1',
				'null' => false,
				'default' => 0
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

		$this->forge->addPrimaryKey('fun_id');
		$this->forge->addForeignKey('uuid_id', 'uuid', 'uuid_id', 'NO ACTION', 'NO ACTION');
		$this->forge->addForeignKey('emp_id', 'empresa', 'emp_id', 'NO ACTION', 'NO ACTION');
		$this->forge->addForeignKey('pes_id', 'pessoa', 'pes_id', 'NO ACTION', 'NO ACTION');
		
		$this->forge->createTable('usuario_funcionario', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('usuario_funcionario', true, true);
	}
}
