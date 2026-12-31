<?php

declare(strict_types=1);

use yii\db\Migration;

final class m261231_030000_create_login_attempts_table extends Migration
{
    public function up(): void
    {
        $table = $this->db->getTableSchema('login_attempts', true);
        if ($table !== null) {
            $missing = array_diff(['username', 'ip_address', 'user_agent', 'attempted_at'], $table->columnNames);
            if ($missing) {
                throw new RuntimeException('Kolom login_attempts belum lengkap. Periksa ' . implode(', ', $missing));
            }

            return;
        }

        $this->createTable('login_attempts', [
            'id' => $this->primaryKey(),
            'username' => $this->string(255)->notNull(),
            'ip_address' => $this->string(45)->notNull(),
            'user_agent' => $this->string(255)->notNull(),
            'attempted_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'INDEX idx_login_attempts_recent (username, ip_address, attempted_at)',
        ], 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }

    public function down(): bool
    {
        // Tabel mungkin sudah ada sebelum migrasi dan berisi riwayat login.
        return false;
    }
}
