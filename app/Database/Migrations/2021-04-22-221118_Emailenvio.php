<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Emailenvio extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'eme_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'eme_data_cadastro' => [
				'type' => 'datetime',
				'null' => false,
			],
			'eme_data_envio' => [
				'type' => 'datetime',
				'null' => false,
			],
			'eme_nome_dest' => [
				'type' => 'varchar',
				'constraint' => '50',
				'null' => false
			],
			'eme_email_dest' => [
				'type' => 'varchar',
				'constraint' => '50',
				'null' => false
			],
			'eme_telefone' => [
				'type' => 'varchar',
				'constraint' => '11',
				'null' => false
			],
			'eme_assunto' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => false
			],
			'eme_msg' => [
				'type' => 'text',
				'null' => false
			],
			'eme_enviado' => [
				'type' => 'int',
				'null' => false,
				'default' => 0,
			],
			'eme_log' => [
				'type' => 'text',
				'null' => false
			],
			'ped_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('eme_id');
		$this->forge->addForeignKey('ped_id', 'pedido', 'ped_id', 'NO ACTION', 'NO ACTION');
		$this->forge->createTable('email_envio', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('email_envio', true, true);
	}
}
