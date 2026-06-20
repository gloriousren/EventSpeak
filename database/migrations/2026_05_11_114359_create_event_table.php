<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('event')) {
            Schema::create('event', function (Blueprint $table) {

                $table->increments('id_event');

                $table->string('jenis_event', 255);
                $table->string('nama_event', 255);
                $table->text('deskripsi');

                $table->date('tanggal');
                $table->time('jam');

                $table->string('lokasi', 255);
                $table->integer('harga');

                $table->string('pemateri', 100)->nullable();
                $table->string('gambar', 255)->nullable();

                $table->unsignedInteger('id_penyelenggara');

                $table->enum('status', [
                    'draft',
                    'published'
                ])->default('draft');

                $table->foreign('id_penyelenggara')
                    ->references('id_penyelenggara')
                    ->on('penyelenggara')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('event');
    }
};