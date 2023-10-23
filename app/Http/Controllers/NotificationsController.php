<?php

namespace App\Http\Controllers;

use App\Helpers\StatusHelper;
use App\Http\Resources\NotificationListResource;
use App\Http\Resources\PlayerResource;
use App\Models\Friendship;
use App\Models\Player;

class NotificationsController extends Controller
{

    /**
     * @OA\Get(
     *      path="/api/notifications/new",
     *      tags={"Уведомления"},
     *      summary="Новые",
     *      description="Новые",
     *     security={ {"Bearer": {} }},
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="Приглашение успешно отклонено"),
     *              @OA\Examples(example="Неудачно", value={"success":false}, summary="Ошибка при отклонении приглашения")
     *          ),
     *     ),
     * @OA\Response(
     *          response=404,
     *          description="Не найдено приглашение со стасусом {Ожидает}",
     *     )
     *     )
     */
    public function new()
    {
        /* @var $user Player */
        $user = auth()->user();

        $l = Friendship::where('friend_id', $user->id)->where('status', StatusHelper::STATUS_WAIT)->get();
        return NotificationListResource::collection($l);
    }
}
