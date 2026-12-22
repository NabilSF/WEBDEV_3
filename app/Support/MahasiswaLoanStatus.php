<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class MahasiswaLoanStatus
{
    public const MENUNGGU = 'menunggu';
    public const DISETUJUI = 'disetujui';
    public const DITOLAK = 'ditolak';
    public const DIPINJAM = 'dipinjam';
    public const SEBAGIAN = 'sebagian';
    public const SELESAI = 'selesai';

    /** Status yang alatnya masih berada di peminjam (stok masih terpakai). */
    public const ACTIVE = [
        self::DISETUJUI,
        self::DIPINJAM,
        self::SEBAGIAN,
    ];

    public const LABELS = [
        self::MENUNGGU => 'Menunggu Persetujuan',
        self::DISETUJUI => 'Disetujui',
        self::DITOLAK => 'Ditolak',
        self::DIPINJAM => 'Sedang Dipinjam',
        self::SEBAGIAN => 'Sebagian Dikembalikan',
        self::SELESAI => 'Selesai',
    ];

    public static function label(?string $status): string
    {
        return self::LABELS[$status ?? ''] ?? ucfirst((string) ($status ?? '-'));
    }

    public static function badgeClass(?string $status): string
    {
        return match ($status ?? '') {
            self::MENUNGGU => 'inv-loan-menunggu',
            self::DISETUJUI => 'inv-loan-disetujui',
            self::DITOLAK => 'inv-loan-ditolak',
            self::DIPINJAM => 'inv-loan-dipinjam',
            self::SEBAGIAN => 'inv-loan-dipinjam',
            self::SELESAI => 'inv-loan-selesai',
            default => 'inv-loan-selesai',
        };
    }

    public static function parseDate(mixed $date): ?Carbon
    {
        if ($date === null || $date === '') {
            return null;
        }

        if ($date instanceof Carbon) {
            return $date;
        }

        return Carbon::parse($date);
    }

    public static function formatDate(mixed $date, string $format = 'd/m/Y'): string
    {
        $parsed = self::parseDate($date);

        return $parsed ? $parsed->format($format) : '-';
    }

    public static function formatDateLocalized(mixed $date, string $format = 'l, d F Y'): string
    {
        $parsed = self::parseDate($date);

        return $parsed ? $parsed->locale('id')->translatedFormat($format) : '-';
    }

    public static function formatTime(?string $time): string
    {
        if ($time === null || $time === '') {
            return '-';
        }

        return substr($time, 0, 5);
    }
}
