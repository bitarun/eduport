<?php

//TODO gravatar
if (!function_exists('get_gravatar_image')) {
    function get_gravatar_image($email, $size = 80)
    {
        $address = strtolower(trim($email));
        $hash = hash('sha256', $address);

        return "http://www.gravatar.com/avatar/$hash?s=$size";
    }
}
