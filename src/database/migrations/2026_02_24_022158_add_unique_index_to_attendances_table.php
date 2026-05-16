<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddUniqueIndexToAttendancesTable extends Migration
{
    public function up()
    {
        Schema::table('attendances', function (Blueprint $table) {

            // すでに同名インデックスがあるならスキップ
            $exists = DB::select("
                SHOW INDEX FROM attendances
                WHERE Key_name = 'attendances_user_id_work_date_unique'
            ");

            if (empty($exists)) {
                $table->unique(['user_id', 'work_date'], 'attendances_user_id_work_date_unique');
            }
        });
    }

    public function down()
    {
        Schema::table('attendances', function (Blueprint $table) {

            // あれば落とす（無ければスキップ）
            $exists = DB::select("
                SHOW INDEX FROM attendances
                WHERE Key_name = 'attendances_user_id_work_date_unique'
            ");

            if (!empty($exists)) {
                $table->dropUnique('attendances_user_id_work_date_unique');
            }
        });
    }
}