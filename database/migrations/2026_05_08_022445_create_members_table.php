<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('rfid_code')->unique(); // Kode dari kartu RFID
            $table->string('name');                // Nama pelanggan
            $table->integer('points')->default(0); // Poin belanja
            $table->decimal('balance', 10, 2)->default(0); // Saldo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};