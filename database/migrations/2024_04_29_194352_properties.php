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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('image_dir');
            $table->string('description');
            $table->integer('price');
            $table->string('location');
            $table->string('road');
            $table->enum('sertifikat', ['SHM','HGB','SHP','SHMRS','Girik','AJB ','Tanah Wakaf','HGU','HPL','SIPPT']);
            $table->enum('status', ['available','sold']);
            $table->enum('type', ['21-24','36','45','54','60','70','90','120','140-200','+200']);
            $table->float('LT');
            $table->float('LB');
            $table->integer('bed');
            $table->integer('bathroom');
            $table->string('transportasi');
            $table->string('rumah_sakit');
            $table->string('rumah_makan');
            $table->string('pendidikan');
            $table->string('lain_lain');
            $table->timestamps();
        });

        Schema::create('property_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('property_id');
            $table->string('name');
            $table->dateTime('order_datetime');
            $table->enum('payment_method', ['cash', 'bank']);
            $table->string('negotiation');
            $table->timestamps();

            $table->foreign('property_id')->references('id')->on('properties')->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::create('property_order_fixations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('property_order_id');
            $table->text('limitations');
            $table->enum('fixation_status', ['not_yet', 'agree', 'disagree']);
            $table->timestamps();

            $table->foreign('property_order_id')->references('id')->on('property_orders')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_order_fixations');
        Schema::dropIfExists('property_orders');
        Schema::dropIfExists('properties');
    }
};
