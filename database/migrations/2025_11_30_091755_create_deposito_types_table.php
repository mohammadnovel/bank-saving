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
        Schema::create('deposito_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('yearly_return', 5, 4); // e.g., 0.0600 for 6%
            $table->integer('min_duration_months')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deposito_types');
    }
};
