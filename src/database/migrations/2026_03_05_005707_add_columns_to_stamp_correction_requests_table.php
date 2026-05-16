<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stamp_correction_requests', function (Blueprint $table) {

            // user_id（申請者）
            if (!Schema::hasColumn('stamp_correction_requests', 'user_id')) {
                $table->foreignId('user_id')
                    ->after('id')
                    ->constrained()
                    ->cascadeOnDelete();
            }

            // attendance_id（対象勤怠）
            if (!Schema::hasColumn('stamp_correction_requests', 'attendance_id')) {
                $table->foreignId('attendance_id')
                    ->after('user_id')
                    ->constrained('attendances')
                    ->cascadeOnDelete();
            }

            // target_date（対象日）
            if (!Schema::hasColumn('stamp_correction_requests', 'target_date')) {
                $table->date('target_date')
                    ->after('attendance_id');
            }

            // reason（申請理由）
            if (!Schema::hasColumn('stamp_correction_requests', 'reason')) {
                $table->string('reason', 255)
                    ->after('target_date');
            }

            // status（pending/approved/rejected）
            if (!Schema::hasColumn('stamp_correction_requests', 'status')) {
                $table->string('status', 20)
                    ->default('pending')
                    ->after('reason');
            }

            // approver_id（承認者）
            if (!Schema::hasColumn('stamp_correction_requests', 'approver_id')) {
                $table->foreignId('approver_id')
                    ->nullable()
                    ->after('status')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            // approved_at（承認日時）
            if (!Schema::hasColumn('stamp_correction_requests', 'approved_at')) {
                $table->timestamp('approved_at')
                    ->nullable()
                    ->after('approver_id');
            }

            // unique（任意：同一attendanceでpendingを複数作らせたくない場合）
            // すでにインデックスがある環境もあるので「存在チェック」はMySQL依存で面倒。
            // ここは一旦コメントアウト推奨（必要なら後で追加する）
            // $table->unique(['attendance_id', 'status'], 'scr_attendance_status_unique');
        });
    }

    public function down(): void
    {
        Schema::table('stamp_correction_requests', function (Blueprint $table) {

            // unique を入れた場合だけ外す
            // $table->dropUnique('scr_attendance_status_unique');

            // dropConstrainedForeignId は「存在しない」と落ちることがあるので hasColumn で守る
            if (Schema::hasColumn('stamp_correction_requests', 'approver_id')) {
                $table->dropConstrainedForeignId('approver_id');
            }
            if (Schema::hasColumn('stamp_correction_requests', 'attendance_id')) {
                $table->dropConstrainedForeignId('attendance_id');
            }
            if (Schema::hasColumn('stamp_correction_requests', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }

            $dropCols = [];
            foreach (['target_date', 'reason', 'status', 'approved_at'] as $col) {
                if (Schema::hasColumn('stamp_correction_requests', $col)) {
                    $dropCols[] = $col;
                }
            }
            if (!empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }
};