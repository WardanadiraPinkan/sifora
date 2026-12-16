<?php

declare(strict_types=1);

namespace Helpers;

final class FormatHelper
{
    public static function rupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, '.', '.');
    }

    public static function tanggal(?string $datetime = null): string
    {
        $dt = (string) ($datetime ?? date('Y-m-d H:i:s'));
        return substr($dt, 0, 10);
    }

    public static function tanggalIndo(?string $datetime = null): string
    {
        $dt = (string) ($datetime ?? date('Y-m-d H:i:s'));
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})/', substr($dt, 0, 10), $m)) {
            return date('j F Y');
        }
        $monthsIndo = [
            '',
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
        ];
        return sprintf('%d %s %d', (int) $m[3], $monthsIndo[(int) $m[2]], (int) $m[1]);
    }

    public static function statusBadge(string $status): string
    {
        return match ($status) {
            'diajukan' => 'secondary',
            'diverifikasi' => 'info',
            'diproses' => 'primary',
            'menunggu_suku_cadang' => 'warning',
            'selesai' => 'success',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }

    public static function severityBadge(string $severity): string
    {
        return match ($severity) {
            'ringan' => 'info',
            'sedang' => 'warning',
            'berat' => 'danger',
            default => 'secondary',
        };
    }

    public static function conditionBadge(string $condition): string
    {
        return match ($condition) {
            'baik' => 'primary',
            'rusak_ringan' => 'warning',
            'rusak_berat' => 'danger',
            'perbaikan' => 'info',
            default => 'secondary',
        };
    }
}
