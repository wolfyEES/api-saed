<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('audits', function (Blueprint $table) {
            $table->id();

            // Usuario (opcional)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Información de la petición
            $table->string('ip_address')->nullable();
            $table->string('method'); // GET, POST, PUT, DELETE
            $table->string('url');
            $table->string('route')->nullable();

            // Dispositivo / navegador
            $table->text('user_agent')->nullable();
            $table->string('browser')->nullable();
            $table->string('platform')->nullable(); // Windows, Android, etc
            $table->string('device')->nullable(); // Mobile, Desktop

            // Acción
            $table->string('action')->nullable(); // login, create, update, delete
            $table->string('module')->nullable(); // students, attendance, etc

            // Datos enviados (cuidado con info sensible)
            $table->json('request_data')->nullable();

            // Respuesta
            $table->integer('response_status')->nullable();

            // Ubicación (opcional si usas API externa)
            $table->string('country')->nullable();
            $table->string('city')->nullable();

            // Tiempo de ejecución
            $table->float('execution_time')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
