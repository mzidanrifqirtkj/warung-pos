<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Small tables but often queried/filtered
        Schema::table('suppliers', function (Blueprint $table) {
            $table->index('email');
            $table->index('is_active');
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->index('name');
            $table->index('is_active');
        });

        Schema::table('units', function (Blueprint $table) {
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropIndex(['email']);
            $table->dropIndex(['is_active']);
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['is_active']);
        });

        Schema::table('units', function (Blueprint $table) {
            $table->dropIndex(['name']);
        });
    }
};
