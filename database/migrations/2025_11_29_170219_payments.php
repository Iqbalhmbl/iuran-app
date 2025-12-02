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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('dues_id');
            $table->smallInteger('periode_year');
            $table->tinyInteger('periode_month');
            $table->decimal('amount', 15, 2);
            $table->unsignedBigInteger('file_id')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->string('note', 500)->nullable();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamp('verified_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // unique constraint: one payment per user per period + dues type
            $table->unique(['user_id', 'periode_year', 'periode_month', 'dues_id'], 'uq_user_period');

            // indexes
            $table->index('user_id');
            $table->index('dues_id');

            // foreign keys
            $table->foreign('user_id', 'fk_payments_user')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('dues_id', 'fk_payments_dues')->references('id')->on('dues')->onDelete('restrict');
            $table->foreign('verified_by', 'fk_payments_verified_by')->references('id')->on('users')->onDelete('set null');
            // `file_id` FK will be added in a separate migration after `files` table exists
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
