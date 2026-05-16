<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttendancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // ユーザーと紐付け（usersテーブル）
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // 勤務日
            $table->date('work_date');

            // 出勤・退勤時間
            $table->time('clock_in')->nullable();
            $table->time('clock_out')->nullable();

            // 休憩時間（分）
            $table->integer('break_minutes')->default(0);

            // 勤務ステータス（出勤中・退勤済など）
            $table->string('status')->default('working');

            $table->timestamps();

            // 同じユーザーが同じ日に複数作れないように
            $table->unique(['user_id', 'work_date']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attendances');
    }
}