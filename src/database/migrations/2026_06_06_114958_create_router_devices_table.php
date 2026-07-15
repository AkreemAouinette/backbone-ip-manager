<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('router_devices', function (Blueprint $table) {
            $table->id();

            $table->string('nom_routeur')->unique();
            $table->string('type_routeur', 50);

            $table->unsignedInteger('numero')->nullable();

            $table->string('site');
            $table->string('gouvernorat');

            $table->string('adresse_pop')->nullable();

            $table->ipAddress('ip_management')->nullable()->unique();

            $table->string('vendor')->nullable();
            $table->string('modele')->nullable();

            $table->string('statut', 30)->default('Actif');

            $table->text('commentaire')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('router_devices');
    }
};

