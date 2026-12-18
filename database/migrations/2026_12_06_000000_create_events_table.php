<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla events con los campos del contrato Event.
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->text('description');
            $table->dateTime('starts_at');
            $table->string('venue', 160);
            $table->unsignedSmallInteger('capacity');
            // Estados permitidos: draft, published o cancelled.
            $table->string('status', 20)->default('draft');
            $table->timestamps();
        });
    }

    // Borra la tabla para poder reconstruirla con migrate:fresh.
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
