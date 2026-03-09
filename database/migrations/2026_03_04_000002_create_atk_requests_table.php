<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('atk_requests')) {
            return;
        }

        Schema::create('atk_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_id')->constrained('users');
            $table->foreignId('team_id')->constrained('teams');

            $table->enum('status', [
                'draft',
                'submitted',
                'approved_ketua',
                'rejected_ketua',
                'processed_operator',
                'rejected_operator',
                'completed',
            ])->default('draft');

            $table->foreignId('ketua_id')->nullable()->constrained('users');
            $table->foreignId('operator_id')->nullable()->constrained('users');

            $table->text('ketua_note')->nullable();
            $table->text('operator_note')->nullable();

            $table->timestamp('ketua_decided_at')->nullable();
            $table->timestamp('operator_decided_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atk_requests');
    }
};
