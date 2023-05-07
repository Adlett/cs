<?php

namespace App\Helpers;

interface StatusHelper
{

    const MATCH_STATUS_SEARCH = 1;

    const TEMP_PLAYER_STATUS_SEARCH = 1;
    const TEMP_PLAYER_STATUS_APPROVED = 2;



    const INVITE_STATUS_NEW = 1;
    const INVITE_STATUS_APPROVED = 2;
    const INVITE_STATUS_DECLINED = 3;
}
