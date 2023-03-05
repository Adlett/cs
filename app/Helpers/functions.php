<?php

use Illuminate\Support\Facades\Auth;

/**
 * @return \App\Models\User|null
 */
function getApiUser()
{
    return Auth::guard('api')->user();
}

function getSupportedLocales()
{
    return [
//        'kz' => array('name' => 'Қазақша', 'script' => 'Cyrl', 'native' => 'kz'),
        'ru' => array('name' => 'Русский', 'script' => 'Cyrl', 'native' => 'ru'),
    ];
}
