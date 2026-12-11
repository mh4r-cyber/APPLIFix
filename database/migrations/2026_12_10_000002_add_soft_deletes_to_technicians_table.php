<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Technicians are soft-deleted so past requests and appointments keep
     * showing who did the work. The DB-level unique index on email is dropped
     * (a deleted technician's email must be reusable); uniqueness among active
     * technicians is enforced by TechnicianRequest.
     */
    public function up(): void
    {
        Schema::table('technicians', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });

        Schema::table('technicians', function (Blueprint $table) {
            $table->softDeletes();
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::table('technicians', function (Blueprint $table) {
            $table->dropIndex(['email']);
            $table->dropSoftDeletes();
        });

        Schema::table('technicians', function (Blueprint $table) {
            $table->unique('email');
        });
    }
};
