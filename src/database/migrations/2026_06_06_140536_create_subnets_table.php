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
    Schema::create('subnets', function (Blueprint $table) {
        $table->id();

        $table->foreignId('ip_block_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->string('network');
        $table->unsignedTinyInteger('prefix')->default(30);

        $table->string('first_ip');
        $table->string('second_ip');
        $table->string('broadcast');

        $table->enum('status', [
            'Libre',
            'Occupe'
        ])->default('Libre');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subnets');
    }
};
