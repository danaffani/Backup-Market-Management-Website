<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pemilik', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('alamat');
            $table->foreignId('kota')->constrained('kota');
            $table->string('nik')->unique();
            $table->string('no_wa')->nullable();
            $table->string('no_telp')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->boolean('created_by_superadmin')->default(true);
            $table->foreignId('edited_by')->nullable()->constrained('users');
            $table->boolean('edited_by_superadmin')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemilik');
    }
};
