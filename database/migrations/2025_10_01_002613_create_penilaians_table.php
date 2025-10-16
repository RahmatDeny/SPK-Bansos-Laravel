// database/migrations/xxxx_xx_xx_xxxxxx_create_penilaians_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penduduk_id')->constrained()->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained()->onDelete('cascade');
            $table->float('nilai');
            $table->timestamps();

            $table->unique(['penduduk_id', 'kriteria_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('penilaians');
    }
};
