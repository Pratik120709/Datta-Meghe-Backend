<?php

if (! function_exists('pwd_mask_php')) {
    function pwd_mask_php(string $password): string
    {
        $password = strtolower($password);
        $masked = '';

        for ($i = 0; $i < strlen($password); $i++) {
            $masked .= ord($password[$i]) . '0';
        }

        return rtrim($masked, '0');
    }
}