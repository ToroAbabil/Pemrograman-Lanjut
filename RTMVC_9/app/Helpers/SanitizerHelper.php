<?php

class SanitizerHelper {
    
    public static function clean($data) {
        if (is_array($data)) {
            return array_map([self::class, 'clean'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public static function phone($value) {
        $cleaned = preg_replace('/[^0-9+]/', '', $value);
        if (substr($cleaned, 0, 1) === '0') {
            $cleaned = '+62' . substr($cleaned, 1);
        }
        
        if (preg_match('/^\+62[0-9]{9,13}$/', $cleaned)) {
            return $cleaned;
        }
        return null;
    }

    public static function name($value) {
        $cleaned = preg_replace('/[^a-zA-Z\s\.\']/', '', $value);
        $cleaned = ucwords(strtolower(trim($cleaned)));
        return $cleaned;
    }

    public static function alphanumeric($value) {
        return preg_replace('/[^a-zA-Z0-9]/', '', $value);
    }
}