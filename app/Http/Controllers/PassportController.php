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
     *              @OA\Examples(example="result", value={"success":false}, summary="Не удалось получить steam_id"),
     *          )
     *     ),
     *     @OA\Response(
     *          response=422,
     *          description="Переданы некорректные данные",
     *          @OA\JsonContent(
     *
     *              @OA\Examples(example="result", value={"success":false}, summary="Переданы некорректные данные"),
     *          )
     *     )
 *     )
     */
    public function login()
    {
        $params = [
            'openid.assoc_handle' => \request()->get('openid_assoc_handle'),
            'openid.signed' => \request()->get('openid_signed'),
            'openid.sig' => \request()->get('openid_sig'),
            'openid.ns' => 'http://specs.openid.net/auth/2.0',
            'openid.mode' => 'check_authentication',
        ];
        Log::error($params);
        Log::error(\request()->query());
        Log::error(\request()->all());
        Log::error(\request()->getQueryString());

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
                break;
            }

            $player = Player::firstOrCreate(['steam_id' => $steamID64], ['nickname' => $nickName, 'steam_id' => $steamID64]);

            return \response()->json([
                'success' => true,
                'token' => $player->createToken('cs_go')->plainTextToken,
            ]);

        }else{
            return \response()->json(['success' => false, 'message' => 'не смог пройти валидацию переданных параметров'], 422);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function register(StoreUserRequest $request): JsonResponse
    {
        $input = $request->all();

        $input['password'] = Hash::make($input['password']);

        try {
            DB::beginTransaction();

            /* @noinspection PhpUndefinedMethodInspection */
            $user = User::create($input);

            $input[PlayerContract::FIELD_USER_ID] = $user->id;

            Player::create($input);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error($e->getMessage());
            return response()->json([
                'status' => 'error',
                'errors' => 'internal server error',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'token' => $user->createToken('appToken')->accessToken,
            'user' => new UserResource(data_get($user, 'profile'))
        ]);
    }

    /**
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        if (Auth::user()) {
            /* @noinspection PhpUndefinedMethodInspection */
            $user = Auth::user()->token();
            $user->revoke();

            return response()->json([
                'status' => 'success',
                'message' => 'Logout successfully'
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Unable to Logout'
        ]);
    }

    /**
     * @return JsonResponse
     */
    public function checkLogin()
    {
//        return \Auth::user();
        if (Auth::guard()->check()) {
            return response()->json([
                'status' => 'success',
                'player' => new PlayerResource(Auth::user()),
            ]);
        }

        return response()->json([
            'status' => 'error',
            'user' => null
        ]);
    }

}
