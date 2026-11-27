<?php

class Request
{
    public static function postString(string $name, string $default = ''): string
    {
        $value = $_POST[$name] ?? $default;
        return is_string($value) ? $value : $default;
    }

    public static function csrfValido(): bool
    {
        $expected = $_SESSION['csrf_token'] ?? null;
        $actual = $_POST['csrf_token'] ?? null;

        return is_string($expected) && $expected !== ''
            && is_string($actual) && hash_equals($expected, $actual);
    }
}
