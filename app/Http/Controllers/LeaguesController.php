<?php

namespace App\Http\Controllers;

use App\Http\Requests\League\CreateLeagueRequest;
use App\Models\Leagues;

class LeaguesController extends Controller
{

    /**
     * @OA\Get(
     *      path="/api/sockets/invite-created",
     *      tags={"Веб сокеты"},
     *      summary="Создано приглашение",
     *      description="Приходит игроку, которого пригласили в игру <br> <b>channel</b> - <code>player.{playerId}</code>; <b>bind</b> - <code>.player.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="example", value={"type":"invite_created", "data":{"invite_id":1,"inviter": "some_nickname","inviter_id": 2, "avatar": "url"}}, summary=""),
     *          ),
     *     )
     *     )
     */
    public function inviteCreated()
    {

    }

//    /**
//     * @OA\Get(
//     *      path="/api/sockets/invite-processed",
//     *      tags={"Веб сокеты"},
//     *      summary="Приглашение принято или отклонено",
//     *      description="Приходит игроку, который отправил приглашение в игру <br> <b>channel</b> - <code>player.{playerId}</code>; <b>bind</b> - <code>.player.data</code>",
//     *      @OA\Response(
//     *          response=200,
//     *          description="Пример",
//     *          @OA\JsonContent(
//     *              @OA\Examples(example="Приняли", value={"type":"my_invite_processed", "data":{"invite_id":1,"accepted": true, "nickname": "some_nickname", "player_id": 1, "avatar": "url"}}, summary=""),
//     *              @OA\Examples(example="Отклонили", value={"type":"my_invite_processed", "data":{"invite_id":1,"accepted": false, "nickname": "some_nickname", "player_id": 1, "avatar": "url"}}, summary=""),
//     *          ),
//     *     )
//     *     )
//     */
//    public function inviteProcessed()
//    {
//
//    }

    /**
     * @OA\Get(
     *      path="/api/sockets/player-dropped",
     *      tags={"Веб сокеты"},
     *      summary="Выгнали игрока",
     *      description="Приходит всем участникам матча, кроме того кто выгнал <br> <b>channel</b> - <code>presence-match.{matchId}</code>; <b>bind</b> - <code>.match.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="example", value={"type":"player_dropped", "data":{"match_id":1,"player_id": 2}}, summary=""),
     *          ),
     *     )
     *     )
     */
    public function playerDropped()
    {

    }

    /**
     * @OA\Get(
     *      path="/api/sockets/game-accepted",
     *      tags={"Веб сокеты"},
     *      summary="Игрок принял игру, для отображения кол-ва принявших игру",
     *      description="Приходит всем участникам матча, кроме того кто принял игру <br> <b>channel</b> - <code>presence-match.{matchId}</code>; <b>bind</b> - <code>.match.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="example", value={"type":"game_accepted", "data":{"match_id":1,"player_id": 2, "avatar": "some_url"}}, summary=""),
     *          ),
     *     )
     *     )
     */
    public function gameAccepted()
    {

    }

    /**
     * @OA\Get(
     *      path="/api/sockets/player-exited-from-room",
     *      tags={"Веб сокеты"},
     *      summary="Игрок покинул матч",
     *      description="Приходит всем участникам матча, кроме того кто покинул матч <br> <b>channel</b> - <code>presence-match.{matchId}</code>; <b>bind</b> - <code>.match.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="example", value={"type":"player_exited_from_room", "data":{"match_id":1,"player_id": 2}}, summary=""),
     *          ),
     *     )
     *     )
     */
    public function playerExitedFromRoom()
    {

    }

    /**
     * @OA\Get(
     *      path="/api/sockets/game-found",
     *      tags={"Веб сокеты"},
     *      summary="Для оповещения, что игра найдена и ее надо принять",
     *      description="Приходит всем участникам матча <br> <b>channel</b> - <code>presence-match.{matchId}</code>; <b>bind</b> - <code>.match.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="example", value={"type":"game_found", "data":{"match_id":1}}, summary=""),
     *          ),
     *     )
     *     )
     */
    public function gameFound()
    {

    }

    /**
     * @OA\Get(
     *      path="/api/sockets/player-enter-into-room",
     *      tags={"Веб сокеты"},
     *      summary="Для оповещения, что игрок вошел в комнату и занял какую-то сторону",
     *      description="Приходит всем участникам матча, кроме того кто вошел в комнату <br> <b>channel</b> - <code>presence-match.{matchId}</code>; <b>bind</b> - <code>.match.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="team1", value={"type":"player_enter_into_room", "data":{"match_id":1,"player_id": 2, "nickname": "some_nickname", "side":"team1", "avatar": "url"}}, summary=""),
     *              @OA\Examples(example="team2", value={"type":"player_enter_into_room", "data":{"match_id":1,"player_id": 2, "nickname": "some_nickname", "side":"team2", "avatar": "url"}}, summary=""),
     *          ),
     *     )
     *     )
     */
    public function playerEnterIntoRoom()
    {

    }

    /**
     * @OA\Get(
     *      path="/api/sockets/vote-created",
     *      tags={"Веб сокеты"},
     *      summary="Для оповещения, что был создан голос против или за какую-либо карту",
     *      description="Приходит всем участникам матча, кроме того кто проголосовал <br> <b>channel</b> - <code>presence-match.{matchId}</code>; <b>bind</b> - <code>.match.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="pick", value={"type":"vote_created", "data":{"vetoe_id":1,"map": "de_mirage","ban_or_pick": "pick"}}, summary=""),
     *              @OA\Examples(example="ban", value={"type":"vote_created", "data":{"vetoe_id":1,"map": "de_dust2","ban_or_pick": "ban"}}, summary=""),
     *          ),
     *     )
     *     )
     */
    public function voteCreated()
    {

    }

    /**
     * @OA\Get(
     *      path="/api/sockets/my_turn_to_vote",
     *      tags={"Веб сокеты"},
     *      summary="Для оповещения, что игрок должен проголосовать",
     *      description="Приходит капитану, который должен сейчас проголосовать <br> <b>channel</b> - <code>presence-match.{matchId}</code>; <b>bind</b> - <code>.match.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="pick", value={"type":"my_turn_to_vote", "data":{"player_id":1,"ban_or_pick": "pick"}}, summary=""),
     *              @OA\Examples(example="ban", value={"type":"my_turn_to_vote", "data":{"player_id":1,"ban_or_pick": "ban"}}, summary=""),
     *          ),
     *     )
     *     )
     */
    public function my_turn_to_vote()
    {

    }

    /**
     * @OA\Get(
     *      path="/api/sockets/player_search_game_with_you",
     *      tags={"Веб сокеты"},
     *      summary="Для показа списка игроков, которые ищут игру по тем же параметрам",
     *      description="Приходит всем участникам поиска игры, если только этот игрок не только что начал поиск <br> <b>channel</b> - <code>presence-match.{matchId}</code>; <b>bind</b> - <code>.match.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="with normal nicknames", value={"type":"player_search_game_with_you", "data":{{"nickname":"some_nickname1", "country_id":1, "avatar": null}, {"nickname":"some_nickname2", "country_id":null, "avatar": "some_url"}}}, summary=""),
     *              @OA\Examples(example="with null nicknames", value={"type":"player_search_game_with_you", "data":{{"nickname":null, "country_id":1, "avatar": null}, {"nickname":"some_nickname2", "country_id":null, "avatar": "some_url"}}}, summary=""),
     *          ),
     *     )
     *     )
     */
    public function player_search_game_with_you()
    {

    }

    /**
     * @OA\Get(
     *      path="/api/sockets/game_is_ready",
     *      tags={"Веб сокеты"},
     *      summary="Для показа данных игрового сервера",
     *      description="Приходит всем участникам поиска игры когда все приняли игру <br> <b>channel</b> - <code>presence-match.{matchId}</code>; <b>bind</b> - <code>.match.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="with normal server data", value={"type":"game_is_ready", "data":{"ip":"123.254.26.54", "port":2005}}, summary="Когда все нормально"),
     *              @OA\Examples(example="with null server data", value={"type":"game_is_ready", "data":{"ip":null, "port":null}}, summary="Когда нет доступных серверов или не найден матч"),
     *          ),
     *     )
     *     )
     */
    public function game_is_ready()
    {

    }

//    /**
//     * @OA\Get(
//     *      path="/api/sockets/player_exited_from_lobby",
//     *      tags={"Веб сокеты"},
//     *      summary="Когда игрок покинул лобби",
//     *      description="Приходит всем участникам поиска игры, кроме того, кто покинул игру <br> <b>channel</b> - <code>player.{playerId}</code>; <b>bind</b> - <code>.player.data</code>",
//     *      @OA\Response(
//     *          response=200,
//     *          description="Пример",
//     *          @OA\JsonContent(
//     *              @OA\Examples(example="with normal server data", value={"type":"player_exited_from_lobby", "data":{"player_id":1}}, summary="Когда все нормально"),
//     *          ),
//     *     )
//     *     )
//     */
//    public function player_exited_from_lobby()
//    {
//
//    }

    /**
         * @OA\Get(
         *      path="/api/sockets/lobby_data",
         *      tags={"Веб сокеты"},
         *      summary="Когда изменился состав лобби",
         *      description="Приходит всем участникам поиска игры При изменении участников лобби (кто-то добавился, кто-то ушел или кикнули) <br> <b>channel</b> - <code>presence-player.{playerId}</code>; <b>bind</b> - <code>.player.data</code>",
         *      @OA\Response(
         *          response=200,
         *          description="Пример",
         *          @OA\JsonContent(
         *              @OA\Examples(example="with normal server data", value={"type":"lobby_data", "data":{{"nickname":"1212","player_id":3,"country_id":null,"avatar":null,"is_creator":false}, {"nickname":"11123","player_id":4,"country_id":323,"avatar":"https://avatars.steamstatic.com/fef49e7fa7e1997310d705b2a6158ff8dc1cdfeb.jpg","is_creator":true}}}, summary="Когда все нормально"),
         *          ),
         *     )
         *     )
         */
    public function lobby_data()
    {

    }


    /**
     * @OA\Get(
     *      path="/api/sockets/start_search_match",
     *      tags={"Веб сокеты"},
     *      summary="Когда начался поиск игры",
     *      description="Приходит всем участникам лобби кроме создателя <br> <b>channel</b> - <code>presence-player.{playerId}</code>; <b>bind</b> - <code>.player.data</code>",
     *      @OA\Response(
     *          response=200,
     *          description="Пример",
     *          @OA\JsonContent(
     *              @OA\Examples(example="with normal server data", value={"type":"start_search_match", "data":{"match_id":1}}, summary="Когда все нормально"),
     *              @OA\Examples(example="with error server data", value={"type":"start_search_match", "data":{"match_id":null}}, summary="Когда что-то не так"),
     *          ),
     *     )
     *     )
     */
    public function start_search_match()
    {

    }

//    /**
//     * @OA\Get(
//     *      path="/api/sockets/creator_exited_from_lobby",
//     *      tags={"Веб сокеты"},
//     *      summary="Когда создатель покинул лобби",
//     *      description="Приходит всем участникам поиска игры, кроме того, кто покинул игру <br> <b>channel</b> - <code>player.{playerId}</code>; <b>bind</b> - <code>.player.data</code>",
//     *      @OA\Response(
//     *          response=200,
//     *          description="Пример",
//     *          @OA\JsonContent(
//     *              @OA\Examples(example="with normal server data", value={"type":"creator_exited_from_lobby", "data":{"player_id":1}}, summary="Когда все нормально"),
//     *          ),
//     *     )
//     *     )
//     */
//    public function creator_exited_from_lobby()
//    {
//
//    }

//    /**
//     * @OA\Get(
//     *      path="/api/leagues",
//     *      tags={"Лиги"},
//     *      summary="Список лиг",
//     *      description="Returns list of projects",
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *           @OA\JsonContent(
//     *                   type="array", @OA\Items(ref="#/components/schemas/League"),
// *              )
//     *       )
//     *     )
//     */
//    public function index()
//    {
//        return Leagues::all()->append('players');
//    }
//
//    /**
//     * @OA\Get(
//     *      path="/api/leagues/{id}",
//     *      tags={"Лиги"},
//     *      summary="Просмотр лиги",
//     *      @OA\Parameter(
//     *         name="id",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *      @OA\Response(
//     *          response=200,
//     *         description="Success",
//     *              @OA\JsonContent(
//     *                  ref="#components/schemas/League",
//     *              )
//     *          ),
//     *       ),
//     *)
//     */
//    public function show(Leagues $league)
//    {
//        return $league->append('players')->toArray();
//    }
//
//
//
//    /**
//     * @OA\Post(
//     *      path="/api/leagues/factory/{count}",
//     *      tags={"Лиги"},
//     *      summary="Создание лиг с рандомными данными",
//     *      @OA\Parameter(
//     *         name="count",
//     *         in="path",
//     *         required=true,
//     *     ),
//     *      @OA\Response(
//     *          response=200,
//     *          description="Успешное создание",
//     *      )
//     *)
//     */
//    public function factory($count)
//    {
//        Leagues::factory($count)->create();
//        return ['success' => true];
//    }
}
