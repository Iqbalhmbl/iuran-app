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
        Schema::table('users', function (Blueprint $table) {
            // add foreign keys after referenced tables exist
            if (!Schema::hasColumn('users', 'wilayah_id')) {
                return;
            }

            $table->foreign('wilayah_id', 'fk_users_wilayah')
                ->references('id')->on('wilayah')
                ->onDelete('set null');

            $table->foreign('lingkungan_id', 'fk_users_lingkungan')
                ->references('id')->on('lingkungan')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // drop foreign keys if they exist
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = null;
            try {
                $doctrineTable = $sm->listTableDetails($table->getTable());
            } catch (\Exception $e) {
                // table does not exist
            }

            if ($doctrineTable && $doctrineTable->hasForeignKey('fk_users_wilayah')) {
                $table->dropForeign('fk_users_wilayah');
            }
            if ($doctrineTable && $doctrineTable->hasForeignKey('fk_users_lingkungan')) {
                $table->dropForeign('fk_users_lingkungan');
            }
        });
    }
};
