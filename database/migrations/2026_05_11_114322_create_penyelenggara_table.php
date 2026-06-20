<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('penyelenggara')) {
            Schema::create('penyelenggara', function (Blueprint $table) {
                $table->increments('id_penyelenggara');
                $table->string('instansi', 100);
                $table->string('peran', 100);
                $table->text('deskripsi_instansi');
                $table->text('portofolio_instansi');

                $table->unsignedInteger('id_user');
                $table->bigInteger('saldo')->default(0);

                $table->foreign('id_user')
                    ->references('id_user')
                    ->on('user')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('penyelenggara');
    }
};