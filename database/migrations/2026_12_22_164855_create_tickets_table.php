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
Schema::create('tickets', function (Blueprint $table) {
    $table->id();
    $table->foreignId('client_id')->constrained();
    $table->foreignId('sla_level_id')->constrained();
    $table->foreignId('technician_id')->nullable()->constrained('users');
    $table->string('title');
    $table->text('description')->nullable();
    $table->string('status')->default('ouvert');
    $table->dateTime('response_due_at')->nullable();
    $table->dateTime('resolution_due_at')->nullable();
    $table->dateTime('responded_at')->nullable();
    $table->dateTime('resolved_at')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
