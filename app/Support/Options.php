<?php

namespace App\Support;

/** Shared lists used by the forms. */
class Options
{
    public const STUDENT_STATUS = ['aktif' => 'Aktif', 'cuti' => 'Cuti', 'tidak_aktif' => 'Tidak Aktif', 'tamat' => 'Tamat'];
    public const USER_STATUS = ['aktif' => 'Aktif', 'tidak_aktif' => 'Tidak Aktif'];
    public const CLASS_STATUS = ['aktif' => 'Aktif', 'tidak_aktif' => 'Tidak Aktif', 'penuh' => 'Penuh'];
    public const DAYS = ['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu', 'Ahad'];
    public const ATTENDANCE = ['Hadir', 'Tidak Hadir', 'Lewat', 'Sakit', 'Cuti'];
    public const SPECIALTIES = ['Al-Quran', 'Tajwid', 'Fardhu Ain', 'Hadith', 'Fiqh', 'Seerah', 'Tafsir', 'Bahasa Arab', 'Akidah', 'Tasawwuf'];

    public static function statusColour(string $status): string
    {
        return match ($status) {
            'aktif', 'Hadir' => 'text-emerald-700',
            'tidak_aktif', 'Tidak Hadir', 'ditolak' => 'text-red-600',
            'cuti', 'Cuti', 'Lewat', 'Sakit', 'menunggu', 'penuh' => 'text-amber-600',
            default => 'text-slate-600',
        };
    }

    public static function statusLabel(string $status): string
    {
        return __(match ($status) {
            'aktif' => 'Aktif', 'cuti' => 'Cuti', 'tidak_aktif' => 'Tidak Aktif', 'tamat' => 'Tamat',
            'menunggu' => 'Menunggu', 'ditolak' => 'Ditolak', 'penuh' => 'Penuh',
            default => $status,
        });
    }
}