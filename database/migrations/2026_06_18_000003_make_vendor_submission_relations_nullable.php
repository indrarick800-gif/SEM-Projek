<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->makeNullable('deliveryorder', 'userID');
        $this->makeNullable('notification', 'userID');
        $this->normalizeSupplierInactiveDate();
    }

    public function down(): void
    {
        // Intentionally left unchanged. Existing records may legitimately be NULL.
    }

    private function normalizeSupplierInactiveDate(): void
    {
        if (DB::getDriverName() !== 'mysql'
            || ! Schema::hasTable('supplier')
            || ! Schema::hasColumn('supplier', 'inactiveDate')) {
            return;
        }

        DB::statement(
            'ALTER TABLE `supplier` MODIFY `inactiveDate` TIMESTAMP NULL DEFAULT NULL'
        );
    }

    private function makeNullable(string $table, string $column): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $metadata = DB::selectOne(
            'SELECT COLUMN_TYPE, IS_NULLABLE
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND COLUMN_NAME = ?',
            [$table, $column]
        );

        if (! $metadata || strtoupper((string) $metadata->IS_NULLABLE) === 'YES') {
            return;
        }

        $columnType = (string) $metadata->COLUMN_TYPE;
        DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` {$columnType} NULL");
    }
};
