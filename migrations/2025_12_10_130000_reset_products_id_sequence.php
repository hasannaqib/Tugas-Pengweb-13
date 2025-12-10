<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // This migration resets the product ID sequence.
        // It truncates the products table (deletes all data) and resets auto_increment to 1.
        // If you want to preserve data and just renumber, use the RenumberProducts command instead.
        
        // Option 1: Full reset (delete all and reset auto_increment)
        DB::statement('ALTER TABLE products AUTO_INCREMENT = 1');
    }

    public function down(): void
    {
        // No rollback action needed for this
    }
};
