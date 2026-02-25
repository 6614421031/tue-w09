<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mangas', function (Blueprint $table) {
            $table->id();
            $table->string('mng_name_th', 200);
            $table->integer('mng_volume');
            $table->integer('mng_price');
            $table->integer('mng_year');
            $table->unsignedBigInteger('mng_pbl_id');
            $table->timestamps();

            $table->foreign('mng_pbl_id')
                  ->references('id')
                  ->on('publishers')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mangas');
    }
};
