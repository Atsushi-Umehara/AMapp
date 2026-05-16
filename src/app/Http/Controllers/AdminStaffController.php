<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminStaffController extends Controller
{
    /**
     * コンストラクタ
     * 管理者のみアクセス可能
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * PG10 スタッフ一覧（管理者）
     *
     * URL:
     * /admin/staff/list
     *
     * 表示内容
     * ・スタッフ名
     * ・メールアドレス
     * ・月次勤怠（詳細リンク）
     */
    public function list(Request $request)
    {
        // スタッフ一覧取得
        $staffs = User::query()
            ->select(['id', 'name', 'email'])
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.staff.list', [
            'staffs' => $staffs,
        ]);
    }
}