<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (["reports", "complaints"] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('reporter_name')->nullable();
                $table->string('reporter_phone', 30)->nullable();
                $table->string('reporter_email')->nullable();
                $table->string('tracking_token_hash', 64)->nullable()->index();
            });
        }

        // Existing installations: make user_id nullable so guest submissions do not need fake accounts.
        // MySQL/MariaDB are the intended cPanel database engines for this deployment.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE reports DROP FOREIGN KEY reports_user_id_foreign');
            DB::statement('ALTER TABLE reports MODIFY user_id BIGINT UNSIGNED NULL');
            DB::statement('ALTER TABLE reports ADD CONSTRAINT reports_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL');
            DB::statement('ALTER TABLE complaints DROP FOREIGN KEY complaints_user_id_foreign');
            DB::statement('ALTER TABLE complaints MODIFY user_id BIGINT UNSIGNED NULL');
            DB::statement('ALTER TABLE complaints ADD CONSTRAINT complaints_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL');
        }
    }

    public function down(): void
    {
        foreach (["reports", "complaints"] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->dropIndex($tableName.'_tracking_token_hash_index');
                $table->dropColumn(['reporter_name', 'reporter_phone', 'reporter_email', 'tracking_token_hash']);
            });
        }
    }
};
