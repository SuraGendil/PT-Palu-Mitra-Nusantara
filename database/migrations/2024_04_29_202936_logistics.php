<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('goods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('unit_price');
            $table->string('description');
            $table->timestamps();
        });

        Schema::create('purchases_of_goods', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('goods_id');
            $table->unsignedBigInteger('user_id');
            $table->integer('total_goods');
            $table->integer('total_price');
            $table->string('description');
            $table->dateTime('purchase_date');
            $table->timestamps();
            $table->foreign('goods_id')->references('id')->on('goods')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases_of_goods');
        Schema::dropIfExists('goods');
    }
};
