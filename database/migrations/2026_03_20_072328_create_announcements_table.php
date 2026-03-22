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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('message');

            // Quién lo crea (admin/directivo)
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();

            // Tipo de destinatario
            $table->enum('target', ['all', 'students', 'teachers', 'parents'])->default('all');

            // Opcional: por grupo
            $table->foreignId('group_id')->nullable()->constrained()->nullOnDelete();

            // Fecha de publicación
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
