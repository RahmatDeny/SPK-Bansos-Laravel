<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Menggunakan perintah raw SQL untuk mengubah tipe kolom tanpa DBAL
        DB::statement('ALTER TABLE kriterias MODIFY COLUMN batas_bawah DECIMAL(15,2) NULL');
        DB::statement('ALTER TABLE kriterias MODIFY COLUMN batas_atas DECIMAL(15,2) NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Kembalikan ke tipe data sebelumnya
        DB::statement('ALTER TABLE kriterias MODIFY COLUMN batas_bawah FLOAT NULL');
        DB::statement('ALTER TABLE kriterias MODIFY COLUMN batas_atas FLOAT NULL');
    }
};
