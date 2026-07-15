<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('backbone_links', function (Blueprint $table) {
            $table->string('interface_a')->nullable()->change();
            $table->string('interface_b')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('backbone_links', function (Blueprint $table) {
            $table->string('interface_a')->nullable(false)->change();
            $table->string('interface_b')->nullable(false)->change();
        });
    }
};
