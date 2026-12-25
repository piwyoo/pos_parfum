<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }
        DB::statement('PRAGMA foreign_keys=OFF');
        DB::statement('CREATE TABLE aromas_new (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR NOT NULL, category VARCHAR NOT NULL, description TEXT, price NUMERIC NOT NULL DEFAULT 0, created_at DATETIME, updated_at DATETIME)');
        DB::statement('INSERT INTO aromas_new (id, name, category, description, price, created_at, updated_at) SELECT id, name, category, description, price, created_at, updated_at FROM aromas');
        DB::statement('DROP TABLE aromas');
        DB::statement('ALTER TABLE aromas_new RENAME TO aromas');
        DB::statement('PRAGMA foreign_keys=ON');
    }

    public function down(): void
    {
    }
};
