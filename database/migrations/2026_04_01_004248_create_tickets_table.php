<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1️⃣ Criar tabela tickets sem FK autorreferenciada
        Schema::create('tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('parent_ticket_id')->nullable();
            $table->string('title');
            $table->text('description');
            $table->string('status'); // open, pending, in_progress, resolved, closed
            $table->string('priority'); // low, medium, high, urgent
            $table->string('area'); // Direção / Secretaria
            $table->uuid('user_id'); // cliente
            $table->uuid('assigned_to')->nullable(); // atendente
            $table->timestamps();

            // FKs simples com users
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('assigned_to')->references('id')->on('users');
        });

        // 2️⃣ Adicionar FK autorreferenciada depois
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreign('parent_ticket_id')->references('id')->on('tickets')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['parent_ticket_id']);
            $table->dropForeign(['user_id']);
            $table->dropForeign(['assigned_to']);
        });

        Schema::dropIfExists('tickets');
    }
};