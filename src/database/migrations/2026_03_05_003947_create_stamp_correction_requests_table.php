<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStampCorrectionRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stamp_correction_requests', function (Blueprint $table) {

            $table->id();

            // ユーザー
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // 対象の勤怠
            $table->foreignId('attendance_id')
                ->constrained()
                ->cascadeOnDelete();

            // 対象日
            $table->date('target_date');

            // 修正申請時刻
            $table->time('requested_clock_in')->nullable();
            $table->time('requested_clock_out')->nullable();

            $table->time('requested_break_start')->nullable();
            $table->time('requested_break_end')->nullable();

            // 申請理由
            $table->text('reason');

            // ステータス
            // pending / approved / rejected
            $table->string('status')->default('pending');

            // 承認日時
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stamp_correction_requests');
    }
}