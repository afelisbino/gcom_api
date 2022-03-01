<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pagamento extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'pag_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'pag_data' => [
				'type' => 'datetime',
				'null' => false
			],
			'pag_token_transacao' => [
				'type' => 'varchar',
				'constraint' => '255',
				'null' => false,
			],
			'pag_ret_transacao' => [
				'type' => 'JSON',
				'null' => false
			],
			'pag_req_transacao' => [
				'type' => 'JSON',
				'null' => false
			],
			'ped_id' => [
				'type' => 'int',
				'null' => false,
			],
			'uuid_id' => [
				'type' => 'int',
				'null' => false
			]
		]);

		$this->forge->addPrimaryKey(['pag_id', 'uuid_id', 'ped_id']);

		$this->forge->addForeignKey('ped_id', 'pedido', 'ped_id', 'CASCADE', 'CASCADE');
		$this->forge->addForeignKey('uuid_id', 'uuid', 'uuid_id', 'CASCADE', 'CASCADE');

		$this->forge->createTable('pagamento', true, ['engine' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('pagamento', true, true);
	}
}
