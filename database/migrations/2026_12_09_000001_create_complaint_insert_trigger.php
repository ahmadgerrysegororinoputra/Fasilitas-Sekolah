<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_complaints_after_insert');
            DB::unprepared(<<<'SQL'
                CREATE TRIGGER trg_complaints_after_insert
                AFTER INSERT ON complaints
                FOR EACH ROW
                INSERT INTO complaint_logs (complaint_id, user_id, status_from, status_to, note, created_at, updated_at)
                VALUES (NEW.id, NEW.user_id, NULL, NEW.status, 'Pengaduan baru dibuat oleh pelapor.', NOW(), NOW())
            SQL);
        } elseif ($driver === 'sqlite') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_complaints_after_insert');
            DB::unprepared(<<<'SQL'
                CREATE TRIGGER trg_complaints_after_insert
                AFTER INSERT ON complaints
                FOR EACH ROW
                BEGIN
                    INSERT INTO complaint_logs (complaint_id, user_id, status_from, status_to, note, created_at, updated_at)
                    VALUES (NEW.id, NEW.user_id, NULL, NEW.status, 'Pengaduan baru dibuat oleh pelapor.', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
                END
            SQL);
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'sqlite'], true)) {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_complaints_after_insert');
        }
    }
};
