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
        Schema::create('master_items', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->integer('harga_beli');
    $table->integer('laba'); // persen
    $table->integer('harga_jual')->nullable();
    $table->foreignId('supplier_id')->constrained('suppliers');
    $table->foreignId('jenis_id')->constrained('jenis');
    $table->string('foto')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('master_items');
    }
};
