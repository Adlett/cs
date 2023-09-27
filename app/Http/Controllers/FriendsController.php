<?php

namespace App\Http\Controllers;

use App\Helpers\StatusHelper;
use App\Http\Resources\PlayerResource;
use App\Models\Friendship;
use App\Models\Player;

class FriendsController extends Controller
{

    /**
     * @OA\Post(
     *      path="/api/friends/{id}",
     *      tags={"Друзья"},
     *      summary="Отправить запрос",
     *      description="Отправить запрос",
     *     security={ {"Bearer": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     description="ID игрока",
     *     ),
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
    public function sendFriendRequest($id)
    {
        $currentPlayerId = \Auth::user()->id;
//        return (auth()->user()->friends());
        $player = Friendship::firstOrCreate(
            [
                'player_id' => $currentPlayerId,
                'friend_id' => $id,
            ],
            [
                'player_id' => $currentPlayerId,
                'friend_id' => $id,
                'status' => StatusHelper::STATUS_WAIT
            ]);
//        auth()->user()->friends()->attach($player);
        return response()->json(['success' => true]);
    }

    /**
     * @OA\Get(
     *      path="/api/friends",
     *      tags={"Друзья"},
     *      summary="Список",
     *      description="Список",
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
    public function getFriends()
    {
        /* @var $user Player */
        $user = auth()->user();
        $playerIds = Friendship::where(function($q) use ($user){
            $q->where('player_id', $user->id)
                ->orWhere('friend_id', $user->id);
        })->where('status', StatusHelper::STATUS_ACTIVE)->select(['player_id', 'friend_id'])->get()->all();

        foreach ($playerIds as $key => $item){
            if($item['player_id'] != $user->id){
                $playerIds[] = $item['player_id'];
            }

            if($item['friend_id'] != $user->id){
                $playerIds[] = $item['friend_id'];
            }
            unset($playerIds[$key]);
        }
//        return $playerIds;
//        $playerIds = data_get($playerIds, ['player_id', 'friend_id']);
//        return $playerIds;
        $friends = Player::whereIn('id', $playerIds)->get()/*->get(['status' => StatusHelper::STATUS_ACTIVE])*/;
        return PlayerResource::collection($friends);
    }

    /**
     * @OA\Delete(
     *      path="/api/friends/{id}",
     *      tags={"Друзья"},
     *      summary="Удалить",
     *      description="Удалить",
     *     security={ {"Bearer": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *     description="ID игрока",
     *     ),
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
    public function removeFriend(Player $player)
    {
        /* @var $currentPlayer Player */
        $currentPlayer = auth()->user();
        $currentPlayer->activeFriends()->updateExistingPivot($player, ['status' => StatusHelper::STATUS_INACTIVE]);
        return response()->json(['success' => true]);
    }

    /**
     * @OA\Post(
     *      path="/api/friends/accept/{id}",
     *      tags={"Друзья"},
     *      summary="Принять",
     *      description="Принять",
     *     security={ {"Bearer": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID игрока"
     *     ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="Приглашение успешно принято"),
     *              @OA\Examples(example="Неудачно", value={"success":false}, summary="Ошибка при отклонении приглашения")
     *          ),
     *     ),
     * @OA\Response(
     *          response=404,
     *          description="Не найдено приглашение со стасусом {Ожидает}",
     *     )
     *     )
     */
    public function acceptFriendRequest(Player $player)
    {

        /* @var $user Player */
        $user = auth()->user();
        $user->waitingFriends()->updateExistingPivot($player, ['status' => StatusHelper::STATUS_ACTIVE]);
//        event(new PlayerEvent($model->inviter, type: PlayerEvent::TYPE_LOBBY_DATA, accepted: false, invite: $model));
        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * @OA\Get(
     *      path="/api/friends/waiting",
     *      tags={"Друзья"},
     *      summary="Ожидающие подтверждения",
     *      description="Ожидающие подтверждения",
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
    public function getWaitingFriends()
    {
        /* @var $user Player */
        $user = auth()->user();
        $friends = $user->waitingFriends/*->get(['status' => StatusHelper::STATUS_ACTIVE])*/;

        return PlayerResource::collection($friends);
    }

    /**
     * @OA\Post(
     *      path="/api/friends/decline/{id}",
     *      tags={"Друзья"},
     *      summary="Отклонить",
     *      description="Отклонить",
     *     security={ {"Bearer": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID игрока"
     *     ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="Успешно", value={"success":true}, summary="Приглашение успешно Отклонено"),
     *              @OA\Examples(example="Неудачно", value={"success":false}, summary="Ошибка при отклонении приглашения")
     *          ),
     *     ),
     * @OA\Response(
     *          response=404,
     *          description="Не найдено приглашение со стасусом {Ожидает}",
     *     )
     *     )
     */
    public function declineFriendRequest(Player $player)
    {

        /* @var $user Player */
        $user = auth()->user();
        $user->waitingFriends()->updateExistingPivot($player, ['status' => StatusHelper::STATUS_DECLINED]);
//        event(new PlayerEvent($model->inviter, type: PlayerEvent::TYPE_LOBBY_DATA, accepted: false, invite: $model));
        return response()->json([
            'success' => true,
        ]);
    }
}
