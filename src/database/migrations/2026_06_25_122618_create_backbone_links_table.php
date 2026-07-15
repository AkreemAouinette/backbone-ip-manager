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
    Schema::create('backbone_links', function (Blueprint $table) {
        $table->id();

        $table->foreignId('router_a_id')
              ->constrained('router_devices')
              ->cascadeOnDelete();

        $table->foreignId('router_b_id')
              ->constrained('router_devices')
              ->cascadeOnDelete();

        $table->string('interface_a');

        $table->string('interface_b');

        $table->foreignId('subnet_id')
              ->constrained('subnets')
              ->cascadeOnDelete();

        $table->text('description')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('backbone_links');
    }
};
