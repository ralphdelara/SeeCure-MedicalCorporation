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
        Schema::create('radiology_package_tests', function (Blueprint $table) {
            $table->foreignId('radiology_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('radiology_test_id')->constrained()->cascadeOnDelete();
            $table->primary(['radiology_package_id', 'radiology_test_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('radiology_package_tests');
    }
};
