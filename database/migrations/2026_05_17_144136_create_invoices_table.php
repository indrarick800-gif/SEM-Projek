<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invoice')) {
            return;
        }

        Schema::create('invoice', function (Blueprint $table) {
            $table->increments('invoiceID');
            $table->unsignedInteger('DOID');
            $table->unsignedInteger('userID');
            $table->unsignedInteger('supplierID');
            $table->date('issueDate');
            $table->decimal('subTotal', 10, 2);
            $table->decimal('tax', 10, 2);
            $table->decimal('creditNote', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->string('status', 20)->default('Draft');
            $table->string('reason')->nullable();
            $table->date('createdAt')->useCurrent();
            $table->text('description')->nullable();
            $table->unsignedInteger('invoiceNumber')->unique();
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('penalties', 10, 2)->default(0);
            $table->text('proofofDelivery')->nullable();

            $table->foreign('DOID')->references('DOID')->on('deliveryorder')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('userID')->references('userID')->on('customer')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('supplierID')->references('supplierID')->on('supplier')->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice');
    }
};
