<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only add the column & foreign key if it does not already exist
        if (!Schema::hasColumn('products', 'store_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('store_id')->nullable()->after('stock');
            });

            // Add FK only if the referenced table exists and column types should match.
            if (Schema::hasTable('stores')) {
                Schema::table('products', function (Blueprint $table) {
                    $table->foreign('store_id')->references('id')->on('stores')->onDelete('SET NULL');
                });
            } else {
                // stores table not found; skip FK creation to avoid errno 150.
                // You should create the stores migration before adding FK, or run a separate migration after stores exists.
            }
        }
    }

    public function down(): void
    {
        // Only attempt to drop if the column exists
        if (Schema::hasColumn('products', 'store_id')) {
            Schema::table('products', function (Blueprint $table) {
                // dropForeign will fail if the FK name differs; use dropForeign with array and ignore if not present
                try {
                    $table->dropForeign(['store_id']);
                } catch (\Throwable $e) {
                    // ignore: foreign key may not exist or have different name
                }

                $table->dropColumn('store_id');
            });
        }
    }
};
