<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('auditlog')) {
            $this->addColumnIfMissing('auditlog', 'username', "ALTER TABLE auditlog ADD username VARCHAR(100) NULL AFTER userID");
            $this->addColumnIfMissing('auditlog', 'module', "ALTER TABLE auditlog ADD module VARCHAR(100) NULL AFTER username");
            $this->addColumnIfMissing('auditlog', 'description', "ALTER TABLE auditlog ADD description TEXT NULL AFTER action");
            $this->addColumnIfMissing('auditlog', 'status', "ALTER TABLE auditlog ADD status VARCHAR(30) NULL DEFAULT 'Success' AFTER affectedRecord");
        }

        if (Schema::hasTable('notification')) {
            $this->addColumnIfMissing('notification', 'recipientEmail', "ALTER TABLE notification ADD recipientEmail VARCHAR(150) NULL AFTER status");
            $this->addColumnIfMissing('notification', 'recipientPhone', "ALTER TABLE notification ADD recipientPhone VARCHAR(30) NULL AFTER recipientEmail");
            $this->addColumnIfMissing('notification', 'emailStatus', "ALTER TABLE notification ADD emailStatus VARCHAR(30) NULL AFTER recipientPhone");
            $this->addColumnIfMissing('notification', 'errorMessage', "ALTER TABLE notification ADD errorMessage TEXT NULL AFTER emailStatus");
            $this->addColumnIfMissing('notification', 'sentAt', "ALTER TABLE notification ADD sentAt DATETIME NULL AFTER createdAt");
        }

        if (Schema::hasTable('invoice')) {
            try {
                DB::statement("ALTER TABLE invoice MODIFY status VARCHAR(30) NOT NULL DEFAULT 'Draft'");
            } catch (Throwable $exception) {
                // Ignore if the database driver does not support MODIFY.
            }
        }

        if (Schema::hasTable('deliveryorder')) {
            try {
                DB::statement("ALTER TABLE deliveryorder MODIFY status VARCHAR(30) NOT NULL DEFAULT 'Draft'");
            } catch (Throwable $exception) {
                // Ignore if the database driver does not support MODIFY.
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('auditlog')) {
            $this->dropColumnIfExists('auditlog', 'username');
            $this->dropColumnIfExists('auditlog', 'module');
            $this->dropColumnIfExists('auditlog', 'description');
            $this->dropColumnIfExists('auditlog', 'status');
        }

        if (Schema::hasTable('notification')) {
            $this->dropColumnIfExists('notification', 'recipientEmail');
            $this->dropColumnIfExists('notification', 'recipientPhone');
            $this->dropColumnIfExists('notification', 'emailStatus');
            $this->dropColumnIfExists('notification', 'errorMessage');
            $this->dropColumnIfExists('notification', 'sentAt');
        }
    }

    private function addColumnIfMissing(string $table, string $column, string $sql): void
    {
        if (! Schema::hasColumn($table, $column)) {
            DB::statement($sql);
        }
    }

    private function dropColumnIfExists(string $table, string $column): void
    {
        if (Schema::hasColumn($table, $column)) {
            DB::statement("ALTER TABLE {$table} DROP COLUMN {$column}");
        }
    }
};
