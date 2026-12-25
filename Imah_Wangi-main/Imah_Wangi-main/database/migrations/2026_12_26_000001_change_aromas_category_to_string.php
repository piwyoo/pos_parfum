<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE aromas MODIFY category VARCHAR(100) NOT NULL");
        }
        // SQLite tidak membatasi isi kolom enum, jadi tidak perlu diubah.
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE aromas MODIFY category ENUM('top','middle','base') NOT NULL");
        }
    }
};
