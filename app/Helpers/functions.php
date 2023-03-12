<?php

use Illuminate\Support\Facades\Auth;


if(!function_exists('getApiUser')){
    /**
     * @return \App\Models\User|null
     */
    function getApiUser()
    {
        return Auth::guard('api')->user();
    }
}

if(!function_exists('getApiUser')) {
    function getSupportedLocales()
    {
        return [
//        'kz' => array('name' => 'Қазақша', 'script' => 'Cyrl', 'native' => 'kz'),
            'ru' => array('name' => 'Русский', 'script' => 'Cyrl', 'native' => 'ru'),
        ];
    }
}
