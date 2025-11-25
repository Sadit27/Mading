<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update enum untuk menambah pending dan rejected
        DB::statement("ALTER TABLE artikels MODIFY COLUMN status ENUM('draft', 'pending', 'publish', 'rejected') DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE artikels MODIFY COLUMN status ENUM('draft', 'publish') DEFAULT 'draft'");
    }
};