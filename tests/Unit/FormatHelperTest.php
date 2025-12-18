<?php

namespace Tests\Unit;

use App\Helpers\FormatHelper;
use Tests\TestCase;

class FormatHelperTest extends TestCase
{
    public function test_format_date(): void
    {
        $this->assertEquals('18/12/2025', FormatHelper::formatDate('2025-12-18'));
        $this->assertEquals('01/01/2024', FormatHelper::formatDate('2024-01-01'));
        $this->assertEquals('-', FormatHelper::formatDate(null));
    }

    public function test_format_datetime(): void
    {
        $this->assertEquals('18/12/2025 14:30', FormatHelper::formatDateTime('2025-12-18 14:30:00'));
        $this->assertEquals('-', FormatHelper::formatDateTime(null));
    }

    public function test_format_datetime_full(): void
    {
        $this->assertEquals('18/12/2025 14:30:45', FormatHelper::formatDateTimeFull('2025-12-18 14:30:45'));
        $this->assertEquals('-', FormatHelper::formatDateTimeFull(null));
    }

    public function test_format_currency(): void
    {
        $this->assertEquals('1.000.000₫', FormatHelper::formatCurrency(1000000));
        $this->assertEquals('500.000₫', FormatHelper::formatCurrency(500000));
        $this->assertEquals('0₫', FormatHelper::formatCurrency(0));
        $this->assertEquals('1.000.000', FormatHelper::formatCurrency(1000000, false));
        $this->assertEquals('-', FormatHelper::formatCurrency(null));
    }

    public function test_format_currency_decimal(): void
    {
        $this->assertEquals('1.000.000,50₫', FormatHelper::formatCurrencyDecimal(1000000.5));
        $this->assertEquals('500.000,00₫', FormatHelper::formatCurrencyDecimal(500000));
        $this->assertEquals('-', FormatHelper::formatCurrencyDecimal(null));
    }

    public function test_format_phone(): void
    {
        $this->assertEquals('0912 345 678', FormatHelper::formatPhone('0912345678'));
        $this->assertEquals('028 1234 5678', FormatHelper::formatPhone('02812345678'));
        $this->assertEquals('0912 345 678', FormatHelper::formatPhone('0912-345-678'));
        $this->assertEquals('-', FormatHelper::formatPhone(null));
        $this->assertEquals('-', FormatHelper::formatPhone(''));
    }

    public function test_format_number(): void
    {
        $this->assertEquals('1.234.567', FormatHelper::formatNumber(1234567));
        $this->assertEquals('1.234,56', FormatHelper::formatNumber(1234.56, 2));
        $this->assertEquals('-', FormatHelper::formatNumber(null));
    }

    public function test_format_percent(): void
    {
        $this->assertEquals('75,5%', FormatHelper::formatPercent(75.5));
        $this->assertEquals('100,0%', FormatHelper::formatPercent(100));
        $this->assertEquals('-', FormatHelper::formatPercent(null));
    }

    public function test_format_file_size(): void
    {
        $this->assertEquals('0 B', FormatHelper::formatFileSize(0));
        $this->assertEquals('500,0 B', FormatHelper::formatFileSize(500));
        $this->assertEquals('1,0 KB', FormatHelper::formatFileSize(1024));
        $this->assertEquals('1,5 MB', FormatHelper::formatFileSize(1572864));
    }

    public function test_format_order_status(): void
    {
        $this->assertEquals('Chờ xử lý', FormatHelper::formatOrderStatus('pending'));
        $this->assertEquals('Đã xác nhận', FormatHelper::formatOrderStatus('confirmed'));
        $this->assertEquals('Đang giao', FormatHelper::formatOrderStatus('shipping'));
        $this->assertEquals('Đã giao', FormatHelper::formatOrderStatus('delivered'));
        $this->assertEquals('Đã hủy', FormatHelper::formatOrderStatus('cancelled'));
        $this->assertEquals('unknown', FormatHelper::formatOrderStatus('unknown'));
    }

    public function test_format_shipper_status(): void
    {
        $this->assertEquals('Hoạt động', FormatHelper::formatShipperStatus('active'));
        $this->assertEquals('Đang giao hàng', FormatHelper::formatShipperStatus('delivering'));
        $this->assertEquals('Nghỉ phép', FormatHelper::formatShipperStatus('on_leave'));
        $this->assertEquals('Đã khóa', FormatHelper::formatShipperStatus('blocked'));
    }

    public function test_format_role(): void
    {
        $this->assertEquals('Super Admin', FormatHelper::formatRole('super_admin'));
        $this->assertEquals('Quản trị viên', FormatHelper::formatRole('admin'));
        $this->assertEquals('Nhân viên', FormatHelper::formatRole('staff'));
    }

    public function test_truncate(): void
    {
        $this->assertEquals('Hello...', FormatHelper::truncate('Hello World', 5));
        $this->assertEquals('Hello World', FormatHelper::truncate('Hello World', 50));
        $this->assertEquals('Xin chào...', FormatHelper::truncate('Xin chào các bạn', 8));
    }
}

