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
        Schema::create ( 'sanpham', function ($table) {
            $table->increments ( 'id' );
            $table->string ( 'ten' ,50); // kiểu varchar, mặc định 255
            $table->float ( 'gia' );
            $table->integer('soluong')->default(0);
            $table->integer('id_loaisanpham')->unsigned();
            $table->foreign('id_loaisanpham')->references('id')->on('loaisanpham');
        } );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('sanpham');
    }
};
