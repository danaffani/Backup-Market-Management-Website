<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('riwayat_pemilikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_tenant')->constrained('tenant');
            $table->date('tgl_transaksi');
            $table->foreignId('id_pemilik_lama')->constrained('pemilik');
            $table->foreignId('id_pemilik_baru')->constrained('pemilik');
            $table->foreignId('created_by')->constrained('users');
            $table->boolean('created_by_superadmin')->default(true);
            $table->foreignId('edited_by')->nullable()->constrained('users');
            $table->boolean('edited_by_superadmin')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('riwayat_pemilikan');
    }
};
