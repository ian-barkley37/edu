<?php

namespace Edugpt\Utils;

class StringUtils {

    public static function sanitize(string $text): string
    {
        // Convert the text to lowercase
        $text = strtolower($text);

        // Remove all punctuation and quotes
        $text = preg_replace("/[^a-z0-9]+/", " ", $text);

        // Remove multiple spaces
        $text = preg_replace('/\s+/', ' ', $text);

        // Trim spaces from the beginning and end
        $text = trim($text);

        return $text;
    }


    public static function SanitizeAndHash(string $text): string
    {
       return self::eduGPTHash('sha256', self::sanitize($text));
    }

    public static function eduGPTHash(string $text): string
    {
        return hash('sha256', $text);
    }
}
