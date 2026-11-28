<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('license_requests', function (Blueprint $table) {
            $table->id();
            $table->string('store_name');
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('machine_id', 32)->index();
            $table->string('transfer_number', 64)->index();
            $table->enum('plan_type', ['MONTHLY', 'YEARLY', 'LIFETIME'])->default('YEARLY');
            $table->string('plan_label');
            $table->enum('status', ['PENDING', 'APPROVED'])->default('PENDING');
            $table->date('reg_date')->nullable();
            $table->string('expiry_date', 20)->nullable();
            $table->string('activation_key', 64)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('license_requests');
    }
};
