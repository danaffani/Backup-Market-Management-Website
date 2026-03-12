<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pengelola', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            
            $table->renameColumn('id_user', 'id_admin');
            
            $table->foreign('id_admin')->references('id')->on('local_admin')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('pengelola', function (Blueprint $table) {
            $table->dropForeign(['id_admin']);
            
            $table->renameColumn('id_admin', 'id_user');
            
            $table->foreign('id_user')->references('id')->on('users');
        });
    }
};
