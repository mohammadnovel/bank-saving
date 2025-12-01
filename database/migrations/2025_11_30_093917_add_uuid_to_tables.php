<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add UUID to users table
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('uuid')->unique()->after('id');
        });

        // Add UUID to deposito_types table
        Schema::table('deposito_types', function (Blueprint $table) {
            $table->uuid('uuid')->unique()->after('id');
        });

        // Add UUID to accounts table
        Schema::table('accounts', function (Blueprint $table) {
            $table->uuid('uuid')->unique()->after('id');
        });

        // Add UUID to transactions table
        Schema::table('transactions', function (Blueprint $table) {
            $table->uuid('uuid')->unique()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });

        Schema::table('deposito_types', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });

        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });
    }
};
