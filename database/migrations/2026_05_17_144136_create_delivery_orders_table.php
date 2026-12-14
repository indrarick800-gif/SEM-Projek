<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('deliveryorder')) {
            return;
        }

        Schema::create('deliveryorder', function (Blueprint $table) {
            $table->increments('DOID');
            $table->unsignedInteger('supplierID');
            $table->string('PONumber', 80);
            $table->unsignedInteger('userID')->nullable();
            $table->string('DONumber', 10)->unique();
            $table->text('DOLink')->nullable();
            $table->text('proofLink')->nullable();
            $table->string('status', 20)->default('Draft');
            $table->string('reason')->nullable();
            $table->dateTime('createdDate')->useCurrent();
            $table->string('projectReference', 50);

            $table->foreign('supplierID')
                ->references('supplierID')
                ->on('supplier')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('PONumber')
                ->references('PONumber')
                ->on('purchaseorder')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('userID')
                ->references('userID')
                ->on('customer')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveryorder');
    }
};
