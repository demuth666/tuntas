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
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('letter_type_id')->constrained('letter_types')->restrictOnDelete();
            $table->foreignId('agency_id')->nullable()->constrained('agencies')->nullOnDelete();
            $table->string('custom_agency_name')->nullable();
            $table->text('custom_agency_address')->nullable();
            $table->string('course_or_activity');
            $table->jsonb('group_members')->nullable();
            $table->text('purpose');
            $table->date('planned_date');
            $table->string('letter_number')->nullable()->index();
            $table->string('issued_file_path')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->string('status')->default('submitted')->index();
            $table->text('revision_note')->nullable();
            $table->string('receipt_status')->default('pending')->index();
            $table->timestamp('received_at')->nullable();
            $table->string('response_status')->default('pending')->index();
            $table->text('response_note')->nullable();
            $table->string('response_file_path')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_requests');
    }
};
