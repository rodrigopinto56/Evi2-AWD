<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_evidences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('uploaded_by_user_id');
            $table->enum('type', ['DELIVERY_EVIDENCE', 'LOADED_UNIT']);
            $table->string('photo_url', 500);
            $table->dateTime('uploaded_at')->useCurrent();

            $table->foreign('order_id')
                  ->references('id')->on('orders')->onDelete('cascade');

            $table->foreign('uploaded_by_user_id')
                  ->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_evidences');
    }
};
