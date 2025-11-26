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
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->unsignedBigInteger('TransactionID');
            $table->unsignedBigInteger('ProductID');
            $table->integer('Quantity');

            $table->foreign('TransactionID')->references('TransactionID')->on('transactions')->onDelete('CASCADE')->onUpdate('CASCADE');

            $table->foreign('ProductID')->references('ProductID')->on('products')->onDelete('CASCADE')->onUpdate('CASCADE');

            $table->primary(['TransactionID', 'ProductID']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transaction_details');
    }
};
