<?php
/**
 * HELPER.PHP - Fonctions utilitaires
 */

class Helper {
    public static function escape($text) {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    public static function formatPrice($price) {
        return number_format($price, 2, ',', ' ') . ' €';
    }

    public static function formatDate($date) {
        return date('d/m/Y', strtotime($date));
    }

    public static function formatDateTime($datetime) {
        return date('d/m/Y H:i', strtotime($datetime));
    }

    public static function getStars($rating) {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= $i <= $rating ? '★' : '☆';
        }
        return $stars;
    }

    public static function generateReference() {
        return 'BK' . strtoupper(substr(uniqid(), -8));
    }

    public static function getDaysUntil($date) {
        $today = new DateTime();
        $target = new DateTime($date);
        $interval = $today->diff($target);
        return $interval->days;
    }

    public static function slugify($text) {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $text = preg_replace('/[^a-z0-9]+/', '-', strtolower($text));
        return trim($text, '-');
    }

    public static function redirect($url) {
        header('Location: ' . $url);
        exit;
    }

    public static function setFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}