<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Menggunakan perintah SQL langsung karena DBAL tidak kompatibel
        DB::statement('ALTER TABLE penilaians MODIFY nilai DOUBLE');
    }

    public function down()
    {
        // Kembalikan ke tipe data sebelumnya
        DB::statement('ALTER TABLE penilaians MODIFY nilai FLOAT');
    }
};