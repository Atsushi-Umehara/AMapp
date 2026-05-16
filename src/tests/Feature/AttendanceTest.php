<?php

namespace Tests\Feature;

use Tests\TestCase;

class AttendanceTest extends TestCase
{
    /**
     * ログイン画面が表示される
     */
    public function test_login_screen_can_be_rendered()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    /**
     * 管理者ログイン画面が表示される
     */
    public function test_admin_login_screen_can_be_rendered()
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
    }

    /**
     * 未ログイン時は勤怠画面へアクセスできない
     */
    public function test_guest_cannot_access_attendance_page()
    {
        $response = $this->get('/attendance');

        $response->assertRedirect('/login');
    }
}