<?php

namespace App\Models\Definitions;


/**
 *
 * @OA\Schema (
 *     schema="PlayerUpdate",
 *     required={"rating"},
 *     @OA\Property(
 *      property="nickname",
 *      type="string",
 *     description="Ник"
 *  ),
 * @OA\Property (
 *      property="country_id",
 *      type="integer",
 *     description="Страна"
 *  ),
 * @OA\Property (
 *      property="city_id",
 *      type="integer",
 *     description="Город"
 *  ),
 *     @OA\Property(
 *      property="team_id",
 *      type="integer",
 *     description="Команда"
 *  ),
 *     @OA\Property(
 *      property="name",
 *      type="string",
 *     description="Имя"
 *  ),
 *     @OA\Property(
 *      property="surname",
 *      type="string",
 *     description="Фамилия"
 *  ),
 *     @OA\Property(
 *      property="birth_date",
 *      type="date",
 *     description="Дата рождения"
 *  ),
 *     @OA\Property(
 *      property="sex",
 *      type="integer",
 *     description="Пол"
 *  ),
 *     @OA\Property(
 *      property="avatar_id",
 *      type="integer",
 *     description="Аватар"
 *  )
 *
 * )
 *
*/
class PlayerUpdate{

}
