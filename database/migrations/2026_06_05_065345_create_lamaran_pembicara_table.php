<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('lamaran_pembicara')) {
            Schema::create('lamaran_pembicara', function (Blueprint $table) {
                $table->increments('id_lamaran');

                $table->unsignedInteger('id_pembicara');
                $table->unsignedInteger('id_event');

                $table->enum('status', [
                    'pending',
                    'diterima',
                    'ditolak'
                ])->default('pending');

                $table->timestamps();

                $table->foreign('id_pembicara')
                    ->references('id_pembicara')
                    ->on('pembicara')
                    ->onDelete('cascade');

                $table->foreign('id_event')
                    ->references('id_event')
                    ->on('event')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lamaran_pembicara');
    }
};