<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Produto extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'pro_id' => [
				'type' => 'int',
				'null' => false,
				'auto_increment' => true,
			],
			'pro_codigo' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => true,
			],
			'pro_nome' => [
				'type' => 'varchar',
				'constraint' => '50',
				'null' => false,
			],
			'pro_foto' => [
				'type' => 'varchar',
				'constraint' => '100',
				'null' => true
			],
			'pro_valor_venda' => [
				'type' => 'decimal',
				'constraint' => '22,2',
				'null' => false,
				'default' => 0.00,
			],
			'pro_descricao' => [
				'type' => 'text',
				'null' => true,
			],
			'pro_disponivel' => [
				'type' => 'tinyint',
				'null' => false,
				'default' => 1	
			],
			'cat_id' => [
				'type' => 'int',
				'null' => false,
			],
			'frn_id' => [
				'type' => 'int',
				'null' => false,
			],
			'emp_id' => [
				'type' => 'int',
				'null' => false,
			]
		]);

		$this->forge->addPrimaryKey('pro_id');
		$this->forge->addForeignKey('cat_id', 'categoria', 'cat_id', 'NO ACTION', 'NO ACTION');
		$this->forge->addForeignKey('frn_id', 'fornecedor', 'frn_id', 'NO ACTION', 'NO ACTION');
		$this->forge->addForeignKey('emp_id', 'empresa', 'emp_id', 'NO ACTION', 'NO ACTION');

		$this->forge->createTable('produto', true, ['ENGINE' => 'InnoDB']);
	}

	public function down()
	{
		$this->forge->dropTable('produto', true, true);
	}
}
