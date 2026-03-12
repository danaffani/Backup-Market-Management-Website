<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tenant', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('id_pemilik')->constrained('pemilik');
            $table->decimal('latitude_tenant', 10, 7);
            $table->decimal('longitude_tenant', 10, 7);
            $table->decimal('harga_iuran', 10, 2);
            $table->foreignId('id_pasar')->constrained('pasar');
            $table->foreignId('created_by')->constrained('users');
            $table->boolean('created_by_superadmin')->default(true);
            $table->foreignId('edited_by')->nullable()->constrained('users');
            $table->boolean('edited_by_superadmin')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tenant');
    }
};
