<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('auditlog')) {
            return;
        }

        Schema::create('auditlog', function (Blueprint $table) {
            $table->increments('logID');
            $table->unsignedInteger('userID');
            $table->text('action');
            $table->string('affectedRecord', 80);
            $table->dateTime('timeStamp')->useCurrent();

            $table->foreign('userID')
                ->references('userID')
                ->on('customer')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditlog');
    }
};
