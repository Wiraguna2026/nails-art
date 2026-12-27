<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrbitTables extends Migration
{
    public function up()
    {
        $id    = ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true];
        $int   = ['type' => 'INTEGER', 'unsigned' => true, 'default' => 0];
        $text  = static fn (int $n, bool $null = false) => ['type' => 'VARCHAR', 'constraint' => $n, 'null' => $null];
        $time  = ['type' => 'DATETIME', 'null' => true];
        $stamp = ['created_at' => $time, 'updated_at' => $time];

        $this->forge->addField(['id' => $id, 'name' => $text(100), 'email' => $text(150), 'phone' => $text(30, true),
            'password_hash' => $text(255), 'role' => $text(10), 'address' => $text(255, true)] + $stamp);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');

        $this->forge->addField(['id' => $id, 'name' => $text(80), 'category' => $text(30), 'price' => $int,
            'duration' => $int, 'description' => $text(500, true), 'image' => $text(255, true), 'deleted_at' => $time] + $stamp);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('designs');

        $this->forge->addField(['id' => $id,
            'user_id'   => ['type' => 'INTEGER', 'unsigned' => true],
            'design_id' => ['type' => 'INTEGER', 'unsigned' => true],
            'design_name' => $text(80), 'service' => $text(10), 'price' => $int, 'transport' => $int, 'total' => $int,
            'schedule_date' => ['type' => 'DATE'], 'schedule_time' => $text(5), 'note' => $text(300, true),
            'address' => $text(255, true), 'phone' => $text(30, true), 'status' => $text(15),
            'reject_reason' => $text(200, true)] + $stamp);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['schedule_date', 'status']);
        $this->forge->addForeignKey('user_id', 'users', 'id');
        $this->forge->addForeignKey('design_id', 'designs', 'id');
        $this->forge->createTable('orders');

        $this->forge->addField(['name' => $text(50), 'value' => $text(500, true)]);
        $this->forge->addPrimaryKey('name');
        $this->forge->createTable('settings');
    }

    public function down()
    {
        foreach (['orders', 'designs', 'users', 'settings'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
