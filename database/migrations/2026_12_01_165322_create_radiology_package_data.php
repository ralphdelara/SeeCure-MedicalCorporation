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
        Schema::create('radiology_package_data', function (Blueprint $table) {
            $table->foreignUuid('radiology_id')->constrained('radiology', 'id');
            $table->foreignId('radiology_package_id')->constrained();
            $table->primary(['radiology_id', 'radiology_package_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('radiology_package_data');
    }
};
