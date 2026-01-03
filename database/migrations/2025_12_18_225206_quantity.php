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
        Schema::create('quantity', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('id_order');
    $table->unsignedBigInteger('id_product');
    $table->integer('qte');

    $table->foreign('id_order')->references('id')->on('orders');
    $table->foreign('id_product')->references('id')->on('products');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
