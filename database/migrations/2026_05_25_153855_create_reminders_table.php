<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reminder_schedule_id')->nullable()->constrained()->nullOnDelete();
            $table->date('reminder_date');
            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'sent', 'skipped', 'converted'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->index(['reminder_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
