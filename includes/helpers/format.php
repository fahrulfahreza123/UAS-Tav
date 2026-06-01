<?php
if (!function_exists('status_badge_class')) {
    function status_badge_class(?string $status): string
    {
        $s = strtolower(trim((string) $status));
        if ($s === 'paid') {
            return 'success';
        }
        if ($s === 'cancel') {
            return 'danger';
        }
        return 'warning text-dark';
    }
}

if (!function_exists('status_label')) {
    function status_label(?string $status): string
    {
        $s = trim((string) $status);
        return $s !== '' ? $s : 'pending';
    }
}

if (!function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp ' . number_format((int) $amount, 0, ',', '.');
    }
}
?>
