<?php

class StringHelper
{

    public function truncate($text, $maxLength, $suffix = "...")
    {

        if ($maxLength <= 0) {
            throw new Exception(
                "maxLength debe ser mayor que 0"
            );
        }

        if (strlen($text) <= $maxLength) {
            return $text;
        }

        return substr($text, 0, $maxLength) . $suffix;
    }

    public function toSlug($text)
    {

        $text = strtolower($text);

        $text = preg_replace(
            '/[^a-z0-9\s-]/',
            '',
            $text
        );

        $text = trim($text);

        $text = preg_replace('/\s+/', '-', $text);

        return $text;
    }

    public function countWords($text)
    {

        $trimmed = trim($text);

        if ($trimmed === '') {
            return 0;
        }

        $words = preg_split('/\s+/', $trimmed);

        return count($words);
    }
}
