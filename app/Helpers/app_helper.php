<?php

use App\Services\SettingService;

if (! function_exists('format_money')) {
    /**
     * Formats a number as currency using the configured currency/symbol setting.
     */
    function format_money(float|int|string $amount, ?string $symbol = null): string
    {
        static $settings;
        $settings ??= new SettingService();

        $symbol ??= $settings->get('currency_symbol', 'đ');

        return number_format((float) $amount, 0, ',', '.') . ' ' . $symbol;
    }
}

if (! function_exists('format_time')) {
    function format_time(string $time): string
    {
        return substr($time, 0, 5);
    }
}

if (! function_exists('format_date')) {
    function format_date(string $date, string $format = 'd/m/Y'): string
    {
        $ts = strtotime($date);

        return $ts ? date($format, $ts) : $date;
    }
}

if (! function_exists('booking_status_label')) {
    function booking_status_label(string $status): string
    {
        $map = [
            'pending'    => 'Chờ xử lý',
            'confirmed'  => 'Đã xác nhận',
            'checked_in' => 'Đã nhận sân',
            'completed'  => 'Hoàn thành',
            'cancelled'  => 'Đã hủy',
            'expired'    => 'Hết hạn',
        ];

        return $map[$status] ?? ucwords(str_replace('_', ' ', $status));
    }
}

if (! function_exists('booking_status_badge')) {
    function booking_status_badge(string $status): string
    {
        $map = [
            'pending'    => 'warning',
            'confirmed'  => 'primary',
            'checked_in' => 'info',
            'completed'  => 'success',
            'cancelled'  => 'danger',
            'expired'    => 'secondary',
        ];

        $class = $map[$status] ?? 'secondary';
        $label = booking_status_label($status);

        return "<span class=\"badge bg-{$class}\">{$label}</span>";
    }
}

if (! function_exists('court_status_label')) {
    function court_status_label(string $status): string
    {
        $map = [
            'active'      => 'Đang hoạt động',
            'maintenance' => 'Bảo trì',
            'disabled'    => 'Ngừng hoạt động',
        ];

        return $map[$status] ?? ucwords($status);
    }
}

if (! function_exists('court_status_badge')) {
    function court_status_badge(string $status): string
    {
        $map = [
            'active'      => 'success',
            'maintenance' => 'warning',
            'disabled'    => 'secondary',
        ];

        $class = $map[$status] ?? 'secondary';
        $label = court_status_label($status);

        return "<span class=\"badge bg-{$class}\">{$label}</span>";
    }
}

if (! function_exists('court_type_label')) {
    function court_type_label(string $type): string
    {
        return match ($type) {
            'indoor'  => 'Trong nhà',
            'outdoor' => 'Ngoài trời',
            default   => ucfirst($type),
        };
    }
}

if (! function_exists('amenity_label')) {
    function amenity_label(string $amenity): string
    {
        $map = [
            'parking'         => 'Bãi đỗ xe',
            'toilet'          => 'Nhà vệ sinh',
            'shower'          => 'Phòng tắm',
            'air_conditioner' => 'Điều hòa',
            'drinking_water'  => 'Nước uống',
            'locker'          => 'Tủ khóa',
        ];

        return $map[$amenity] ?? ucwords(str_replace('_', ' ', $amenity));
    }
}

if (! function_exists('day_type_label')) {
    function day_type_label(string $dayType): string
    {
        return match ($dayType) {
            'weekday'     => 'Ngày thường',
            'weekend'     => 'Cuối tuần',
            'holiday'     => 'Ngày lễ',
            'custom_date' => 'Ngày tùy chỉnh',
            default       => ucfirst(str_replace('_', ' ', $dayType)),
        };
    }
}

if (! function_exists('frequency_label')) {
    function frequency_label(string $frequency): string
    {
        return match ($frequency) {
            'daily'   => 'Hàng ngày',
            'weekly'  => 'Hàng tuần',
            'monthly' => 'Hàng tháng',
            default   => ucfirst($frequency),
        };
    }
}

if (! function_exists('reason_type_label')) {
    function reason_type_label(string $reasonType): string
    {
        $map = [
            'maintenance'   => 'Bảo trì',
            'tournament'    => 'Giải đấu',
            'private_event' => 'Sự kiện riêng',
            'cleaning'      => 'Vệ sinh',
            'other'         => 'Khác',
        ];

        return $map[$reasonType] ?? ucwords(str_replace('_', ' ', $reasonType));
    }
}

if (! function_exists('slot_status_label')) {
    function slot_status_label(string $status): string
    {
        return match ($status) {
            'available'   => 'Còn trống',
            'booked'      => 'Đã đặt',
            'maintenance' => 'Bảo trì',
            'pending'     => 'Đang giữ chỗ',
            'past'        => 'Đã qua',
            default       => ucfirst($status),
        };
    }
}

if (! function_exists('slot_status_color')) {
    function slot_status_color(string $status): string
    {
        return match ($status) {
            'available'   => '#198754',
            'booked'      => '#dc3545',
            'maintenance' => '#6c757d',
            'pending'     => '#fd7e14',
            'past'        => '#adb5bd',
            default       => '#6c757d',
        };
    }
}

if (! function_exists('admin_role_label')) {
    function admin_role_label(string $role): string
    {
        $map = [
            'super_admin' => 'Quản trị viên cấp cao',
            'manager'     => 'Quản lý',
            'staff'       => 'Nhân viên',
        ];

        return $map[$role] ?? ucwords(str_replace('_', ' ', $role));
    }
}
