<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id('customer_id');
            $table->string('customer_name');
            $table->string('mobile')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->string('order_id')->primary();
            $table->foreignId('customer_id')->constrained('customers', 'customer_id')->cascadeOnDelete();
            $table->string('product_name');
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id('review_id');
            $table->string('order_id');
            $table->unsignedTinyInteger('rating');
            $table->text('review_comment')->nullable();
            $table->timestamps();

            $table->foreign('order_id')->references('order_id')->on('orders')->cascadeOnDelete();
        });

        Schema::create('complaints', function (Blueprint $table) {
            $table->id('complaint_id');
            $table->string('order_id');
            $table->string('complaint_type')->nullable();
            $table->text('complaint_description');
            $table->string('status')->default('Open');
            $table->date('created_date');
            $table->timestamps();

            $table->foreign('order_id')->references('order_id')->on('orders')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('customers');
    }
};
