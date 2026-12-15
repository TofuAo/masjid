<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * Sidebar groups per role, mirroring the original app.
 * Items whose page is not built yet are shown greyed out ("akan datang").
 */
class Menu
{
    public static function roleOf(User $user): string
    {
        foreach (['admin', 'pic', 'ib', 'teacher'] as $role) {
            if ($user->hasAnyRole([$role])) {
                return $role;
            }
        }

        return 'student';
    }

    /** @return array<int, array{key:string,label:string,icon:string,children:array}> */
    public static function for(User $user): array
    {
        $groups = [];
        $item = fn (string $label, string $route, string $icon) => ['label' => $label, 'route' => $route, 'icon' => $icon, 'ready' => Route::has($route)];

        $groups[] = ['key' => 'dashboard', 'label' => 'Utama', 'icon' => 'chart', 'children' => [
            $item('Dashboard', 'dashboard', 'home'),
            $item('Cuaca', 'weather', 'cloud'),
            $item('Waktu Solat', 'azan', 'clock'),
        ]];

        switch (self::roleOf($user)) {
            case 'admin':
                $groups[] = ['key' => 'admin', 'label' => 'Pentadbiran', 'icon' => 'building', 'children' => [
                    $item('Pengurusan Admin', 'admins', 'shield'),
                    $item('Semua Pengguna', 'users', 'users'),
                    $item('Pengguna PIC', 'pic.users', 'user-cog'),
                    $item('Kelulusan Pendaftaran', 'registrations', 'user-check'),
                    $item('Kelulusan PIC', 'pic.approvals', 'shield'),
                    $item('Pusat Notifikasi', 'notifications', 'bell'),
                    $item('Peti Tugasan', 'tasks', 'inbox'),
                ]];
                $groups[] = self::academics($item, ['Pelajar' => 'students', 'Guru' => 'teachers', 'Kelas' => 'classes']);
                $groups[] = self::attendance($item);
                $groups[] = ['key' => 'finance', 'label' => 'Kewangan', 'icon' => 'wallet', 'children' => [
                    $item('Yuran', 'fees', 'card'),
                    $item('Tetapan ToyyibPay', 'toyyibpay', 'card'),
                ]];
                $groups[] = self::reports($item, true);
                $groups[] = ['key' => 'system', 'label' => 'Sistem & Konfigurasi', 'icon' => 'wrench', 'children' => [
                    $item('Hierarki Sistem', 'hierarchy', 'network'),
                    $item('Matriks Kebenaran', 'permissions', 'shield'),
                    $item('Status Sistem', 'system-health', 'activity'),
                    $item('Log Audit', 'audit', 'history'),
                    $item('Tetapan', 'settings', 'sliders'),
                ]];
                break;

            case 'pic':
                $groups[] = self::academics($item, ['Pelajar' => 'students', 'Guru' => 'teachers', 'Kelas' => 'classes']);
                $groups[] = self::attendance($item);
                $groups[] = ['key' => 'finance', 'label' => 'Kewangan', 'icon' => 'wallet', 'children' => [$item('Yuran', 'fees', 'card')]];
                $groups[] = self::reports($item, true);
                $groups[] = ['key' => 'system', 'label' => 'Sistem & Konfigurasi', 'icon' => 'wrench', 'children' => [$item('Hierarki Sistem', 'hierarchy', 'network')]];
                break;

            case 'teacher':
                $groups[] = self::academics($item, ['Pelajar' => 'students', 'Kelas' => 'classes']);
                $groups[] = self::attendance($item);
                $groups[] = self::reports($item, false);
                $groups[] = ['key' => 'system', 'label' => 'Sistem & Konfigurasi', 'icon' => 'wrench', 'children' => [
                    $item('Hierarki Sistem', 'hierarchy', 'network'),
                    $item('Tetapan', 'profile', 'sliders'),
                ]];
                break;

            case 'ib':
                $groups[] = ['key' => 'account', 'label' => 'Akaun', 'icon' => 'user', 'children' => [
                    $item('Akaun IB', 'ib.account', 'user'),
                    $item('Papan Pemuka IB', 'ib.dashboard', 'file-check'),
                ]];
                $groups[] = ['key' => 'reports', 'label' => 'Laporan & Keputusan', 'icon' => 'trend', 'children' => [$item('Laporan', 'reports', 'chart')]];
                $groups[] = ['key' => 'system', 'label' => 'Sistem & Konfigurasi', 'icon' => 'wrench', 'children' => [$item('Tetapan', 'profile', 'sliders')]];
                break;

            default: // student
                $groups[] = ['key' => 'account', 'label' => 'Akaun', 'icon' => 'user', 'children' => [
                    $item('Akaun Saya', 'profile', 'user'),
                    $item('Tukar Kata Laluan', 'password.change', 'key'),
                ]];
                $groups[] = ['key' => 'attendance', 'label' => 'Kehadiran & Aktiviti', 'icon' => 'activity', 'children' => [$item('Kehadiran', 'attendance', 'calendar')]];
                $groups[] = ['key' => 'finance', 'label' => 'Kewangan', 'icon' => 'wallet', 'children' => [$item('Yuran', 'fees', 'card')]];
                $groups[] = ['key' => 'reports', 'label' => 'Laporan & Keputusan', 'icon' => 'trend', 'children' => [
                    $item('Keputusan', 'results', 'doc'),
                    $item('Resit / Ulangan', 'resit', 'doc'),
                ]];
        }

        $groups[] = ['key' => 'support', 'label' => 'Komunikasi & Sokongan', 'icon' => 'radio', 'children' => [
            $item('Pengumuman', 'announcements', 'megaphone'),
            $item('Peti Tugasan', 'tasks', 'inbox'),
            $item('Bantuan', 'help', 'help'),
            $item('Hubungi Kami', 'contact', 'message'),
        ]];

        return $groups;
    }

    private static function academics(callable $item, array $pages): array
    {
        $icons = ['Pelajar' => 'users', 'Guru' => 'cap', 'Kelas' => 'book'];
        $children = [];
        foreach ($pages as $label => $route) {
            $children[] = $item($label, $route, $icons[$label]);
        }

        return ['key' => 'academics', 'label' => 'Pengguna & Akademik', 'icon' => 'user-circle', 'children' => $children];
    }

    private static function attendance(callable $item): array
    {
        return ['key' => 'attendance', 'label' => 'Kehadiran & Aktiviti', 'icon' => 'activity', 'children' => [
            $item('Daftar Masuk / Keluar', 'checkin', 'clock'),
            $item('Kehadiran', 'attendance', 'calendar'),
        ]];
    }

    private static function reports(callable $item, bool $withReports): array
    {
        $children = [$item('Peperiksaan', 'exams', 'book'), $item('Keputusan', 'results', 'doc')];
        if ($withReports) {
            $children[] = $item('Ulangan', 'resit', 'doc');
            $children[] = $item('Laporan', 'reports', 'chart');
        }

        return ['key' => 'reports', 'label' => 'Laporan & Keputusan', 'icon' => 'trend', 'children' => $children];
    }
}