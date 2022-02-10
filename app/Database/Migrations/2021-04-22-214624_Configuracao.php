<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Configuracao extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'conf_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'conf_qtd_min_online' => [
				'type' => 'int',
				'null' => false,
				'default' => 0,
			],
			'conf_gera_cupom_fiscal' => [
				'type' => 'tinyint',
				'constraint' => '1',
				'null' => false,
				'default' => 0
			],
			'conf_host_email_envio' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => false
			],
			'conf_user_email_envio' => [
				'type' => 'varchar',
				'constraint' => '45',
				'null' => false
			],
			'conf_pass_email_envio' => [
				'type' => 'varchar',
				'constraint' => '45',
				'null' => false
			],
			'conf_port_email_envio' => [
				'type' => 'varchar',
				'constraint' => '4',
				'null' => false
			],
			'sis_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('conf_id');
		$this->forge->addForeignKey('sis_id', 'sistema', 'sis_id', 'NO ACTION', 'NO ACTION');
		$this->forge->createTable('configuracao', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('configuracao', true, true);
	}
}
