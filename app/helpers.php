<?php

use App\Models\Setting;
use App\Models\ActivityLog;

if (!function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::getValue($key, $default);
    }
}

if (!function_exists('unreadNotificationsCount')) {
    function unreadNotificationsCount(): int
    {
        return \App\Models\Notification::unread()->count();
    }
}

if (!function_exists('getRecentNotifications')) {
    function getRecentNotifications(int $limit = 5)
    {
        return \App\Models\Notification::latest()->take($limit)->get();
    }
}

if (!function_exists('formatCurrency')) {
    function formatCurrency($amount): string
    {
        return number_format((float) $amount, 0) . ' RWF';
    }
}

if (!function_exists('paymentStatusBadge')) {
    function paymentStatusBadge(string $status): string
    {
        return match($status) {
            'fully_paid' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">Fully Paid</span>',
            'partial' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400">Partial</span>',
            'unpaid' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Unpaid</span>',
            default => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700 dark:bg-gray-900/30 dark:text-gray-400">Unknown</span>',
        };
    }
}
