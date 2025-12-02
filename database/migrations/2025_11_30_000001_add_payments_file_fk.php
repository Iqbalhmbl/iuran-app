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
            if (!Schema::hasColumn('payments', 'file_id')) {
                return;
            }

            // add FK to files table
            $table->foreign('file_id', 'fk_payments_file')
                ->references('id')->on('files')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = null;
            try {
                $doctrineTable = $sm->listTableDetails($table->getTable());
            } catch (\Exception $e) {
                // table missing
            }

            if ($doctrineTable && $doctrineTable->hasForeignKey('fk_payments_file')) {
                $table->dropForeign('fk_payments_file');
            }
        });
    }
};
