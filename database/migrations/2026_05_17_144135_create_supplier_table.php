<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('supplier')) {
            Schema::create('supplier', function (Blueprint $table) {
                $table->increments('supplierID');
                $table->string('supplierName');
                $table->text('billingAddress');
                $table->string('vendorNumber')->unique();
                $table->string('contactPerson');
                $table->string('phoneNum');
                $table->string('email');
                $table->string('status')->default('Active');
                $table->timestamp('inactiveDate')->nullable();
                $table->string('companyName', 100);
                $table->string('username', 50)->unique();
                $table->string('password');
            });
        }

        if (! Schema::hasTable('purchaseorder')) {
            Schema::create('purchaseorder', function (Blueprint $table) {
                $table->string('PONumber', 80)->primary();
                $table->text('details')->nullable();
                $table->timestamp('date')->useCurrent();
                $table->unsignedInteger('supplierID');

                $table->foreign('supplierID')
                    ->references('supplierID')
                    ->on('supplier')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('purchaseorder');
        Schema::dropIfExists('supplier');
    }
};
