<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Migrasi ini tidak dijalankan karena konflik DBAL, 
        // fungsionalitasnya digantikan oleh migrasi lain
        // Kolom akan diubah melalui migrasi 2025_10_01_085028_change_batas_atas_batas_bawah_to_decimal_in_kriterias_table
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Tidak ada perubahan yang dilakukan
    }
};
