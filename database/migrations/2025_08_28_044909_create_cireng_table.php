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
        Schema::create('cireng', function (Blueprint $table) {
            $table->bigIncrements('id_cireng');
            $table->string('gambar', 100);
            $table->integer('harga');
            $table->enum('rasa', ['Ayam Suir Pedas', 'Ayam Suir Gurih', 'Bakso', 'Sosis']);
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
        Schema::dropIfExists('cireng');
    }
};
