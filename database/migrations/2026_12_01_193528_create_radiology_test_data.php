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
        Schema::create('radiology_test_data', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('radiology_id')->constrained('radiology', 'id')->cascadeOnDelete();
            $table->foreignId('radiology_package_id')->nullable()->constrained();
            $table->foreignId('radiology_type_id')->constrained();
            $table->foreignId('radiology_test_id')->constrained();
            $table->foreignUuid('created_by')->constrained('users', 'id');
            $table->foreignUuid('last_modified_by')->nullable()->constrained('users', 'id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('radiology_test_data');
    }
};
