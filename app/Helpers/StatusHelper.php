<?php

namespace App\Helpers;

interface StatusHelper
{

    const MATCH_STATUS_SEARCH = 1;

    const MATCH_STATUS_WAIT_ACCEPT_GAME = 2;//ожидает принятия игры
    const MATCH_STATUS_CREATED = 3; //создан
    const MATCH_STATUS_FINISHED = 4;//завершен

    const TEMP_PLAYER_STATUS_SEARCH = 10;
    const TEMP_PLAYER_STATUS_APPROVED = 20;
    const TEMP_PLAYER_STATUS_ACCEPT_GAME = 30;



    const INVITE_STATUS_NEW = 1;
    const INVITE_STATUS_APPROVED = 2;
    const INVITE_STATUS_DECLINED = 3;
    const INVITE_STATUS_SEARCH_MATCH = 4;
    const INVITE_STATUS_IN_ROOM = 5;
    const INVITE_STATUS_GAME_FINISHED = 6;

    const STATUS_ACTIVE = 10;
    const STATUS_INACTIVE = 0;
    const STATUS_WAIT = 20;
    const STATUS_DECLINED = 30;

    const MAIN_STATUS_LIST = [
        self::STATUS_ACTIVE => 'Активный',
        self::STATUS_INACTIVE => 'Не активный',
    ];
}
