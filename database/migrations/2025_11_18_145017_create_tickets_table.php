<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // owner of the ticket (normal user)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // admin (or staff) assigned to this ticket (optional)
            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title');
            $table->text('description');

            // status and priority as enums
            $table->enum('status', ['open', 'pending', 'resolved'])->default('open');
            $table->enum('priority', ['normal', 'high', 'urgent'])->default('normal');

            // public vs private (for future use)
            $table->boolean('is_public')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
