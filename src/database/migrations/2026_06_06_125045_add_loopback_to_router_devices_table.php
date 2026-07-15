<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('router_devices', function (Blueprint $table) {
            $table->ipAddress('loopback')->nullable()->after('ip_management');
            $table->text('description')->nullable()->after('commentaire');
        });
    }

    public function down(): void
    {
        Schema::table('router_devices', function (Blueprint $table) {
            $table->dropColumn(['loopback', 'description']);
        });
    }
};
