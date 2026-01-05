<?php
// Konfigurasi Aplikasi
class Config {
    // Base URL untuk assets dan links
    // Untuk Laragon/XAMPP, sesuaikan dengan nama folder project
    // Contoh: jika project di http://localhost/sibora/, maka base_url = '/sibora'
    // Jika di root http://localhost/, maka base_url = ''
    public static $base_url = '/sibora';
    
    public static function getBaseUrl() {
        return self::$base_url;
    }
    
    public static function asset($path) {
        return self::$base_url . '/public' . $path;
    }
    
    public static function url($path = '') {
        return self::$base_url . ($path ? '?' . $path : '');
    }
}
?>

