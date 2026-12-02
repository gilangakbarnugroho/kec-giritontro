<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->index(['department_id', 'created_at'], 'reports_department_created_idx');
            $table->index(['assigned_to', 'created_at'], 'reports_assignee_created_idx');
            $table->index(['user_id', 'created_at'], 'reports_owner_created_idx');
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->index(['department_id', 'created_at'], 'complaints_department_created_idx');
            $table->index(['assigned_to', 'created_at'], 'complaints_assignee_created_idx');
            $table->index(['user_id', 'created_at'], 'complaints_owner_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex('reports_department_created_idx');
            $table->dropIndex('reports_assignee_created_idx');
            $table->dropIndex('reports_owner_created_idx');
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropIndex('complaints_department_created_idx');
            $table->dropIndex('complaints_assignee_created_idx');
            $table->dropIndex('complaints_owner_created_idx');
        });
    }
};
