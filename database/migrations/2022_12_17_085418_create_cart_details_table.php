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
        Schema::create('cart_details', function (Blueprint $table) {
            $table->unsignedBigInteger('UserID');
            $table->unsignedBigInteger('ProductID');
            $table->integer('Quantity');

            $table->foreign('UserID')->references('UserID')->on('users')->onDelete('CASCADE')->onUpdate('CASCADE');

            $table->foreign('ProductID')->references('ProductID')->on('products')->onDelete('CASCADE')->onUpdate('CASCADE');

            $table->primary(['UserID', 'ProductID']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('card_details');
    }
};
