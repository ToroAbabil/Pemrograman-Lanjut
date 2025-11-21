<?php

class DateHelper {

    public static function format($date, $format = 'd/m/Y') {
        if (!$date) return null;
        try {
            return date_format(date_create($date), $format);
        } catch (Exception $e) {
            return null;
        }
    }

    public static function age($birthdate) {
        if (!$birthdate) return null;
        try {
            $today = date_create('today');
            $birth = date_create($birthdate);
            $age = date_diff($today, $birth);
            return $age->y;
        } catch (Exception $e) {
            return null;
        }
    }

    public static function diffHuman($date) {
        if (!$date) return 'N/A';
        
        $time = strtotime($date);
        $now = time();
        $diff = $now - $time;

        if ($diff < 60) return 'baru saja';
        
        $intervals = [
            31536000 => 'tahun',
            2592000 => 'bulan',
            604800 => 'minggu',
            86400 => 'hari',
            3600 => 'jam',
            60 => 'menit'
        ];

        foreach ($intervals as $seconds => $label) {
            $delta = $diff / $seconds;
            if ($delta >= 1) {
                $count = floor($delta);
                return $count . ' ' . $label . ' lalu';
            }
        }
        return 'baru saja';
    }

    public static function toMysql($date) {
        if (!$date) return null;
        try {
            return date_format(date_create($date), 'Y-m-d H:i:s');
        } catch (Exception $e) {
            return null;
        }
    }

    public static function isWeekend($date) {
        if (!$date) return false;
        $day = date('N', strtotime($date));
        return ($day == 6 || $day == 7);
    }
}