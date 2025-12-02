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
        Schema::table('payments', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign('fk_payments_file');
        });

        Schema::table('payments', function (Blueprint $table) {
            // Change file_id from integer to string
            $table->string('file_id', 500)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Revert back to integer
            $table->unsignedBigInteger('file_id')->nullable()->change();
        });

        Schema::table('payments', function (Blueprint $table) {
            // Recreate foreign key if needed
            $table->foreign('file_id', 'fk_payments_file')->references('id')->on('files')->onDelete('set null');
        });
    }
};
