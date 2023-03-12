<?php

namespace App\Contracts;

interface PlayerContract
{
    public const FIELD_ID = 'id';
    public const FIELD_USER_ID = 'user_id';
    public const FIELD_NICKNAME = 'nickname';
    public const FIELD_RATING = 'rating';
    public const FIELD_WIN_RATE = 'win_rate';
    public const FIELD_COUNTRY_ID = 'country_id';
    public const FIELD_CITY_ID = 'city_id';
    public const FIELD_STEAM_ID = 'steam_id';
    public const FIELD_CREATED_AT = 'created_at';
    public const FIELD_UPDATED_AT = 'updated_at';
    public const FIELD_TEAM_ID = 'team_id';
}
