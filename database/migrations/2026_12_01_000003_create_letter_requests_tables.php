<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_requests', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no', 40)->unique();
            $table->string('letter_type', 20); // skck, nikah, kk
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('applicant_name', 150);
            $table->text('applicant_phone');
            $table->text('applicant_email')->nullable();
            $table->longText('form_data');
            $table->string('jumlah_lampiran', 50)->nullable();
            $table->string('tracking_token_hash', 64)->nullable()->index();
            $table->string('status', 40)->default('diajukan')->index();
            $table->text('desa_notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('tte_uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('signed_pdf_path', 255)->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();

            $table->index(['department_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['letter_type', 'status']);
        });

        Schema::create('letter_request_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_request_id')->constrained('letter_requests')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_request_histories');
        Schema::dropIfExists('letter_requests');
    }
};
