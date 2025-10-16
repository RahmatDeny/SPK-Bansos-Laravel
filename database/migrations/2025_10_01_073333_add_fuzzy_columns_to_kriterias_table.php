<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kriterias', function (Blueprint $table) {
            $table->enum('tipe', ['fuzzy_linear', 'skor_bobot'])->after('sifat')->default('skor_bobot');
            $table->float('batas_bawah')->nullable()->after('tipe');
            $table->float('batas_atas')->nullable()->after('tipe');
        });
    }

    public function down()
    {
        Schema::table('kriterias', function (Blueprint $table) {
            $table->dropColumn(['tipe', 'batas_bawah', 'batas_atas']);
        });
    }
};
