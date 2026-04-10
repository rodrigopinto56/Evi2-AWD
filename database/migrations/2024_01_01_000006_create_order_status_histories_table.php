<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('changed_by_user_id');
            $table->enum('old_status', [
                'ORDERED', 'IN_PROCESS', 'IN_ROUTE', 'DELIVERED', 'CANCELED',
            ]);
            $table->enum('new_status', [
                'ORDERED', 'IN_PROCESS', 'IN_ROUTE', 'DELIVERED', 'CANCELED',
            ]);
            $table->dateTime('changed_at')->useCurrent();

            $table->foreign('order_id')
                  ->references('id')->on('orders')->onDelete('cascade');

            $table->foreign('changed_by_user_id')
                  ->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
