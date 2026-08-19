<?php

if (!function_exists('get_avatar')) {
    function get_avatar($fileName = null)
    {
        $fileName = $fileName ?: 'avatar.png';
        return asset('/uploads/images/avatars/' . $fileName);
    }
}
