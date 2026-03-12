<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('riwayat_iuran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_tenant')->constrained('tenant');
            $table->string('tahun_bulan');
            $table->decimal('jml_bayar', 10, 2);
            $table->date('tgl_bayar');
            $table->foreignId('created_by')->constrained('users');
            $table->boolean('created_by_superadmin')->default(true);
            $table->foreignId('edited_by')->nullable()->constrained('users');
            $table->boolean('edited_by_superadmin')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('riwayat_iuran');
    }
};
