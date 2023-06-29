<?php

namespace App\Http\Controllers;

use App\Contracts\PlayerContract;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Resources\PlayerResource;
use App\Http\Resources\UserResource;
use App\Http\Responses\FailedResponse;
use App\Http\Responses\SuccessResponse;
use App\Models\Files;
use App\Models\Player;
use App\Models\Profile;
use App\Models\User;
use Exception;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

//use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PassportController extends Controller
{
//    use AuthenticatesUsers;

    /**
     * @OA\Get(
     *      path="/api/login",
     *      tags={"Авторизация"},
     *      summary="Авторизация",
     *      description="Принимает все переменные в query, полученные через редирект из STEAM",
     *
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *
     *              @OA\Examples(example="result", value={"success":true,"token":"token"}, summary="An result object."),
     *          )
     *     ),
     *     @OA\Response(
     *          response=422,
     *          description="Не удалось получить steam_id",
     *          @OA\JsonContent(
     *
     *              @OA\Examples(example="result1", value={"success":false}, summary="Не удалось получить steam_id"),
     *              @OA\Examples(example="result2", value={"success":false}, summary="Переданы некорректные данные"),
     *          )
     *     )
 *     )
     */
    public function login()
    {
        /*$player = Player::find(3);
//
        return \response()->json([
            'success' => true,
            'token' => $player->createToken('cs_go')->plainTextToken,
        ]);*/

        $params = [
            'openid.assoc_handle' => \request()->get('openid_assoc_handle'),
            'openid.signed' => \request()->get('openid_signed'),
            'openid.sig' => \request()->get('openid_sig'),
            'openid.ns' => 'http://specs.openid.net/auth/2.0',
            'openid.mode' => 'check_authentication',
        ];
//        Log::error($params);
//        Log::error(\request()->query());
//        Log::error(\request()->all());
//        Log::error(\request()->getQueryString());

        $signed = explode(',', \request()->get('openid_signed'));

        foreach ($signed as $item) {
            Log::error($item);
            $val = \request()->get('openid_'.str_replace('.', '_', $item));
            $params['openid.'.$item] = stripslashes($val);
        }

        $data = http_build_query($params);

        Log::error($data);
//data prep
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Accept-language: en\r\n".
                    "Content-type: application/x-www-form-urlencoded\r\n".
                    'Content-Length: '.strlen($data)."\r\n",
                'content' => $data,
            ],
        ]);

//get the data
        $result = file_get_contents('https://steamcommunity.com/openid/login', false, $context);

        Log::error($result);
        if(preg_match("#is_valid\s*:\s*true#i", $result)){
            preg_match('#^https://steamcommunity.com/openid/id/([0-9]{17,25})#', \request()->get('openid_claimed_id'), $matches);
            $steamID64 = is_numeric($matches[1]) ? $matches[1] : 0;
            if($steamID64 == 0){
                return \response()->json(['success' => false, 'message' => 'Не обнаружил steam_id'], 422);
            }

            $apiKey = env('STEAM_API_KEY', '');
            $url = "https://api.steampowered.com/ISteamUser/GetPlayerSummaries/v0002/?key=$apiKey&steamids=$steamID64";
            $json_object= file_get_contents($url);

            $d = json_decode($json_object);

            $players = $d->response->players ?? [];
            $nickName = 'None';
            foreach ($players as $player){
                $nickName = $player->personaname;
                $avatarUrl = $player->avatarfull;
                break;
            }

            $player = Player::firstOrCreate(['steam_id' => $steamID64], ['nickname' => $nickName, 'steam_id' => $steamID64, 'external_avatar_url' => $avatarUrl]);

            if(!$player->external_avatar_url){
                $player->external_avatar_url = $avatarUrl;
                $player->save();
            }

            return \response()->json([
                'success' => true,
                'token' => $player->createToken('cs_go')->plainTextToken,
            ]);

        }else{
            return \response()->json(['success' => false, 'message' => 'не смог пройти валидацию переданных параметров'], 422);
        }
    }


    /**
     * @OA\Get(
     *      path="/api/check-login",
     *      tags={"Игроки"},
     *      summary="Получения никнейма текущего игрока",
     *      description="Для проверки токена",
     *      security={ {"Bearer": {} }},
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *          @OA\JsonContent(
     *              @OA\Examples(example="result1", value={"success":true, "id":1, "nickname":"nickname", "avatar":"some_url"}, summary="An result object."),
     *              @OA\Examples(example="result2", value={"success":false, "nickname":null, "id": null}, summary="An result object.22"),
     *          )
     *     ),
     *     @OA\Response(
     *          response=401,
     *          description="Anauhorized",
     *     )
     *     )
     */
    public function checkLogin()
    {
//        return \Auth::user();
        if (Auth::guard()->check()) {
            $player = Auth::user();
            $avatar = null;
            if($player->avatar_id){
                $file = Files::where('id', $player->avatar_id)->first();
                if($file){
                    $avatar = Storage::disk('public')->url(Files::ORIGIN_DIR . $file->file_name);
                }
            }
            if(!$avatar){
                $avatar = $player->external_avatar_url;
            }
            return response()->json([
                'success' => true,
                'nickname' => $player->nickname,
                'id' => $player->id,
                'avatar' => $avatar,
            ]);
        }

        return response()->json([
            'success' => false,
            'nickname' => null,
            'id' => null,
        ]);
    }

}
