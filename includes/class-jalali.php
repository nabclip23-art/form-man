<?php
namespace Form_Man\Includes;

if (!defined('ABSPATH')) exit;

/**
 * 📅 تقویم شمسی (جلالی) و ابزارهای فارسی‌سازی
 */
class Jalali {

    private static $persian_digits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    private static $arabic_digits = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    private static $persian_months = [
        1 => 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور',
        'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'
    ];

    private static $persian_days = [
        'شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنج‌شنبه', 'جمعه'
    ];

    public static function init() {
        // فیلتر برای نمایش تاریخ شمسی در پیشخوان
        add_filter('fm_persian_date', [__CLASS__, 'to_jalali'], 10, 2);
        add_filter('fm_persian_number', [__CLASS__, 'to_persian_digits']);
    }

    /**
     * تبدیل تاریخ میلادی به شمسی
     */
    public static function to_jalali($date, $format = 'Y/m/d H:i') {
        if (empty($date)) return '';

        $timestamp = is_numeric($date) ? $date : strtotime($date);
        if (!$timestamp) return $date;

        $g_y = (int) date('Y', $timestamp);
        $g_m = (int) date('m', $timestamp);
        $g_d = (int) date('d', $timestamp);

        $g_days_in_month = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        $j_days_in_month = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];

        // Leap year check
        if (($g_y % 4 == 0 && $g_y % 100 != 0) || ($g_y % 400 == 0)) {
            $g_days_in_month[1] = 29;
        }

        $gy = $g_y - 1600;
        $gm = $g_m - 1;
        $gd = $g_d - 1;

        $g_day_no = 365 * $gy + (int) (($gy + 3) / 4) - (int) (($gy + 99) / 100) + (int) (($gy + 399) / 400);
        for ($i = 0; $i < $gm; ++$i) {
            $g_day_no += $g_days_in_month[$i];
        }
        $g_day_no += $gd;

        $j_day_no = $g_day_no - 79;
        $j_np = (int) ($j_day_no / 12053);
        $j_day_no = $j_day_no % 12053;

        $jy = 979 + 33 * $j_np + 4 * (int) ($j_day_no / 1461);
        $j_day_no %= 1461;

        if ($j_day_no >= 366) {
            $jy += (int) (($j_day_no - 1) / 365);
            $j_day_no = ($j_day_no - 1) % 365;
        }

        for ($i = 0; $i < 11 && $j_day_no >= $j_days_in_month[$i]; ++$i) {
            $j_day_no -= $j_days_in_month[$i];
        }
        $jm = $i + 1;
        $jd = $j_day_no + 1;

        // Format output
        $output = $format;
        $output = str_replace('Y', $jy, $output);
        $output = str_replace('y', substr($jy, -2), $output);
        $output = str_replace('m', sprintf('%02d', $jm), $output);
        $output = str_replace('n', $jm, $output);
        $output = str_replace('F', self::$persian_months[$jm], $output);
        $output = str_replace('M', self::$persian_months[$jm], $output);
        $output = str_replace('d', sprintf('%02d', $jd), $output);
        $output = str_replace('j', $jd, $output);
        $output = str_replace('H', date('H', $timestamp), $output);
        $output = str_replace('i', date('i', $timestamp), $output);
        $output = str_replace('s', date('s', $timestamp), $output);
        $output = str_replace('l', self::$persian_days[(int) date('w', $timestamp)], $output);

        return self::to_persian_digits($output);
    }

    /**
     * تبدیل اعداد انگلیسی/عربی به فارسی
     */
    public static function to_persian_digits($string) {
        $string = str_replace(self::$arabic_digits, self::$persian_digits, $string);
        return str_replace(range(0, 9), self::$persian_digits, $string);
    }

    /**
     * فرمت عدد با جداکننده هزارگان فارسی
     */
    public static function format_number($number) {
        return self::to_persian_digits(number_format($number));
    }

    /**
     * گرفتن نام ماه شمسی
     */
    public static function get_month_name($month) {
        return isset(self::$persian_months[(int) $month]) ? self::$persian_months[(int) $month] : '';
    }

    /**
     * زمان گذشته به فارسی (مثلاً: ۲ ساعت پیش)
     */
    public static function time_ago($date) {
        $timestamp = is_numeric($date) ? $date : strtotime($date);
        $diff = time() - $timestamp;

        if ($diff < 60) return 'همین الان';
        if ($diff < 3600) return self::to_persian_digits((int)($diff / 60)) . ' دقیقه پیش';
        if ($diff < 86400) return self::to_persian_digits((int)($diff / 3600)) . ' ساعت پیش';
        if ($diff < 604800) return self::to_persian_digits((int)($diff / 86400)) . ' روز پیش';
        if ($diff < 2592000) return self::to_persian_digits((int)($diff / 604800)) . ' هفته پیش';
        if ($diff < 31536000) return self::to_persian_digits((int)($diff / 2592000)) . ' ماه پیش';

        return self::to_jalali($date, 'Y/m/d');
    }
}

Jalali::init();
