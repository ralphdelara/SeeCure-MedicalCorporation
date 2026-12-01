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
        Schema::create('radiology_test_field_data', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('radiology_id')->constrained('radiology', 'id')->cascadeOnDelete();
            $table->foreignUuid('radiology_test_data_id')->constrained('radiology_test_data', 'id');
            $table->foreignId('radiology_field_id')->constrained();
            $table->text('value')->nullable();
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
        Schema::dropIfExists('radiology_test_field_data');
    }
};
