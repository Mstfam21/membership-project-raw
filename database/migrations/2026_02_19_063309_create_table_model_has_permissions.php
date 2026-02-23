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
    Schema::create('model_has_permissions', function (Blueprint $table) {
        $table->id();

        $table->foreignId('permission_id')->constrained()->cascadeOnDelete();

        $table->morphs('model'); 

        $table->unique([
            'permission_id',
            'model_id',
            'model_type'
        ], 'model_permission_unique');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_model_has_permissions');
    }
};
