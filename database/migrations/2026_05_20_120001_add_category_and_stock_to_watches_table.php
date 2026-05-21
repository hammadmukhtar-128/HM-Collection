<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('watches', function (Blueprint $table) {
            if (!Schema::hasColumn('watches', 'category')) {
                $table->string('category')->default('Classic')->after('brand');
            }
            if (!Schema::hasColumn('watches', 'stock')) {
                $table->unsignedInteger('stock')->default(10)->after('price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('watches', function (Blueprint $table) {
            if (Schema::hasColumn('watches', 'stock')) {
                $table->dropColumn('stock');
            }
            if (Schema::hasColumn('watches', 'category')) {
                $table->dropColumn('category');
            }
        });
    }
};
