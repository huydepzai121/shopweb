<?php

namespace App\Helpers;

use Carbon\Carbon;

class FormatHelper
{
    /**
     * Format date to Vietnamese format (DD/MM/YYYY)
     */
    public static function formatDate($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)->format('d/m/Y');
    }

    /**
     * Format datetime with time (DD/MM/YYYY HH:mm)
     */
    public static function formatDateTime($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)->format('d/m/Y H:i');
    }

    /**
     * Format datetime with seconds (DD/MM/YYYY HH:mm:ss)
     */
    public static function formatDateTimeFull($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)->format('d/m/Y H:i:s');
    }

    /**
     * Format relative time (e.g., "2 giờ trước")
     */
    public static function formatRelative($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)->diffForHumans();
    }

    /**
     * Format Vietnamese currency (1.000.000₫)
     */
    public static function formatCurrency($amount, bool $showSymbol = true): string
    {
        if ($amount === null) {
            return '-';
        }

        $formatted = number_format((float) $amount, 0, ',', '.');

        return $showSymbol ? $formatted . '₫' : $formatted;
    }

    /**
     * Format currency with decimal places (1.000.000,50₫)
     */
    public static function formatCurrencyDecimal($amount, int $decimals = 2): string
    {
        if ($amount === null) {
            return '-';
        }

        return number_format((float) $amount, $decimals, ',', '.') . '₫';
    }

    /**
     * Format phone number (0912 345 678)
     */
    public static function formatPhone($phone): string
    {
        if (!$phone) {
            return '-';
        }

        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Format based on length
        $length = strlen($phone);

        if ($length === 10) {
            // Vietnamese mobile: 0912 345 678
            return substr($phone, 0, 4) . ' ' . substr($phone, 4, 3) . ' ' . substr($phone, 7);
        } elseif ($length === 11) {
            // Vietnamese landline: 028 1234 5678
            return substr($phone, 0, 3) . ' ' . substr($phone, 3, 4) . ' ' . substr($phone, 7);
        }

        // Return as-is if unknown format
        return $phone;
    }

    /**
     * Format number with Vietnamese format (1.234.567)
     */
    public static function formatNumber($number, int $decimals = 0): string
    {
        if ($number === null) {
            return '-';
        }

        return number_format((float) $number, $decimals, ',', '.');
    }

    /**
     * Format percentage (75,5%)
     */
    public static function formatPercent($value, int $decimals = 1): string
    {
        if ($value === null) {
            return '-';
        }

        return number_format((float) $value, $decimals, ',', '.') . '%';
    }

    /**
     * Format file size (1,5 MB)
     */
    public static function formatFileSize($bytes): string
    {
        if (!$bytes) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return number_format($bytes, 1, ',', '.') . ' ' . $units[$pow];
    }

    /**
     * Format order status with Vietnamese label
     */
    public static function formatOrderStatus(string $status): string
    {
        $statuses = [
            'pending' => 'Chờ xử lý',
            'confirmed' => 'Đã xác nhận',
            'processing' => 'Đang xử lý',
            'shipping' => 'Đang giao',
            'delivered' => 'Đã giao',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            'returned' => 'Hoàn trả',
        ];

        return $statuses[$status] ?? $status;
    }

    /**
     * Format shipper status with Vietnamese label
     */
    public static function formatShipperStatus(string $status): string
    {
        $statuses = [
            'active' => 'Hoạt động',
            'inactive' => 'Không hoạt động',
            'delivering' => 'Đang giao hàng',
            'on_leave' => 'Nghỉ phép',
            'blocked' => 'Đã khóa',
        ];

        return $statuses[$status] ?? $status;
    }

    /**
     * Format user role with Vietnamese label
     */
    public static function formatRole(string $role): string
    {
        $roles = [
            'super_admin' => 'Super Admin',
            'admin' => 'Quản trị viên',
            'manager' => 'Quản lý',
            'staff' => 'Nhân viên',
            'shipper' => 'Shipper',
        ];

        return $roles[$role] ?? $role;
    }

    /**
     * Truncate text with ellipsis
     */
    public static function truncate(string $text, int $length = 50, string $suffix = '...'): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        return mb_substr($text, 0, $length) . $suffix;
    }
}

