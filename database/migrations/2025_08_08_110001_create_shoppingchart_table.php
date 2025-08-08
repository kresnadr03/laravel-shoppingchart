<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('shoppingchart', function (Blueprint $table) {
        $table->increments('id'); // primary key auto increment
        $table->string('kodebarang'); // harus lowercase, biar konsisten!
        $table->integer('jumlah');
        $table->integer('harga');
        $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shoppingchart');
    }
};
