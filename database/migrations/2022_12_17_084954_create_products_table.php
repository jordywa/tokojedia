<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id('ProductID');
            $table->unsignedBigInteger('ShopID');
            $table->string('ProductName', 50);
            $table->string('ProductDescription', 200);
            $table->integer('ProductPrice');
            $table->string('ProductImageUrl', 100);
            $table->integer('ProductStock');

            $table->foreign('ShopID')->references('ShopID')->on('shops')->onDelete('CASCADE')->onUpdate('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
