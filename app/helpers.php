<?php

use App\Models\Pengaturan;

if (!function_exists('setting')) {
    /**
     * Get setting value by key.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting(string $key, $default = null)
    {
        return Pengaturan::get($key, $default);
    }
}
