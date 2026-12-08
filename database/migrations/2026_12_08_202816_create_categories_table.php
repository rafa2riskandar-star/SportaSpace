
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel sudah tersedia dari project Bab 8.
        if (Schema::hasTable('categories')) {
            return;
        }

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 60)->unique();
            $table->string('ikon', 20)->default('🏅');
            $table->string('deskripsi', 255);
            $table->enum('status', ['Aktif', 'Nonaktif'])
                  ->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Tabel digunakan bersama project Bab 8.
    }
};
