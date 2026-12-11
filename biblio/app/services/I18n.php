<?php

class I18n
{
    private const LANGUAGES = ['fr', 'en'];

    public static function current(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $language = $_SESSION['locale'] ?? 'fr';
        return in_array($language, self::LANGUAGES, true) ? $language : 'fr';
    }

    public static function translate(string $key): string
    {
        static $catalogues = [];
        $language = self::current();
        if (!isset($catalogues[$language])) {
            $catalogues[$language] = require __DIR__ . '/../lang/' . $language . '.php';
        }

        return $catalogues[$language][$key] ?? $key;
    }
}

if (!function_exists('tr')) {
    function tr(string $key): string
    {
        return I18n::translate($key);
    }
}
