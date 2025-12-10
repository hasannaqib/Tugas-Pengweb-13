<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Now that stores table exists, add the foreign key to products.store_id
        if (Schema::hasTable('stores') && Schema::hasColumn('products', 'store_id')) {
            Schema::table('products', function (Blueprint $table) {
                // Check if FK already exists before adding
                $constraint = \DB::select("SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS 
                    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND CONSTRAINT_TYPE = 'FOREIGN KEY'");
                
                $fkExists = false;
                foreach ($constraint as $c) {
                    if ($c->CONSTRAINT_NAME === 'products_store_id_foreign') {
                        $fkExists = true;
                        break;
                    }
                }
                
                if (!$fkExists) {
                    $table->foreign('store_id')->references('id')->on('stores')->onDelete('SET NULL');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'store_id')) {
            Schema::table('products', function (Blueprint $table) {
                try {
                    $table->dropForeign(['store_id']);
                } catch (\Throwable $e) {
                    // FK may not exist; ignore
                }
            });
        }
    }
};
