<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 30)->unique();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('created_by_user_id');
            $table->dateTime('order_datetime');
            $table->text('delivery_address');
            $table->text('notes')->nullable();
            $table->enum('status', [
                'ORDERED', 'IN_PROCESS', 'IN_ROUTE', 'DELIVERED', 'CANCELED',
            ])->default('ORDERED');
            $table->softDeletes();           // deleted_at — logical delete
            $table->timestamps();

            $table->foreign('customer_id')
                  ->references('id')->on('customers');

            $table->foreign('created_by_user_id')
                  ->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
