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
    public const FIELD_NAME = 'name';
    public const FIELD_SURNAME = 'surname';
    public const FIELD_SEX = 'sex';
    public const FIELD_BIRTH_DATE = 'birth_date';
    public const FIELD_AVATAR_ID = 'avatar_id';
    public const FIELD_EXTERNAL_AVATAR_URL = 'external_avatar_url';
    public const FIELD_STATUS = 'status';
    public const FIELD_BAN_END_TIME = 'ban_end_time';

}
