<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pembicara')) {
            Schema::create('pembicara', function (Blueprint $table) {
                $table->increments('id_pembicara');

                $table->string('nama_pembicara', 255);
                $table->string('email_pembicara', 255);
                $table->string('linkedin', 255)->nullable();

                $table->string('bidang_keahlian', 255);
                $table->string('jenis_event', 255);
                $table->string('topik_event', 255);

                $table->text('pengalaman');

                // menyimpan path file portofolio
                $table->string('portofolio', 255);

                $table->unsignedInteger('id_user');

                $table->foreign('id_user')
                    ->references('id_user')
                    ->on('user')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pembicara');
    }
};