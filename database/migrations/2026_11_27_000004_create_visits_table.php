<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->string('recipient_name')->nullable();
            $table->string('purpose');
            $table->text('objective');
            $table->unsignedTinyInteger('visitor_count')->default(1);
            $table->text('message')->nullable();
            $table->date('visit_date');
            $table->time('check_in');
            $table->time('check_out')->nullable();
            $table->enum('status', ['berkunjung', 'selesai'])->default('berkunjung');
            $table->string('receipt_token', 64)->unique();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['visit_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
