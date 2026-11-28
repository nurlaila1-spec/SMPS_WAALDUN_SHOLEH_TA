
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('leave_type', 50);
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason');
            $table->string('attachment')->nullable();
            $table->string('status', 30)->default('pending_tu');

            $table->foreignId('tu_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('tu_approved_at')->nullable();
            $table->text('tu_note')->nullable();

            $table->foreignId('principal_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('principal_approved_at')->nullable();
            $table->text('principal_note')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};