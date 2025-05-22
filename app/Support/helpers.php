<?php

use Illuminate\Support\Facades\DB;

if (!function_exists('getGeneralSetting')) {

    function getGeneralSetting($key, $default = null)
    {
        $value = \DB::table('generals')->value($key);
        return $value ?? $default;
    }
    
}
