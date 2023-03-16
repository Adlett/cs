<?php

namespace App\Http\Controllers;

use App\Contracts\PlayerContract;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Http\Requests\User\StoreUserRequest;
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
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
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

        $signed = explode(',', \request()->get('openid_signed'));

        foreach ($signed as $item) {
            Log::error($item);
            $val = \request()->get('openid_'.str_replace('.', '_', $item));
            $params['openid.'.$item] = stripslashes($val);
        }

        $data = http_build_query($params);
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


        //инфо о игроке по steamID
        //$url = "http://api.steampowered.com/ISteamUser/GetPlayerSummaries/v0002/?key=333837956AD9F30AC83C607A055E294D&steamids=76561198334530555";
        //$json_object= file_get_contents($url);

        if(preg_match("#is_valid\s*:\s*true#i", $result)){
            preg_match('#^https://steamcommunity.com/openid/id/([0-9]{17,25})#', \request()->get('openid_claimed_id'), $matches);
            $steamID64 = is_numeric($matches[1]) ? $matches[1] : 0;
            if($steamID64 == 0){
                //todo
            }

//            $user = User::firstOrCreate(['steam']);
            echo 'request has been validated by open id, returning the client id (steam id) of: ' . $steamID64;
            return view('welcome2');

        }else{
            echo 'error: unable to validate your request';
            exit();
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
        if (Auth::guard('api')->check()) {
            return response()->json([
                'status' => 'success',
                'user' => new UserResource(data_get(getApiUser(), 'profile')),
            ]);
        }

        return response()->json([
            'status' => 'error',
            'user' => null
        ]);
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $user = getApiUser();
        $user->password = Hash::make($request->get('new_password'));
        $user->save();
        return response()->json([
            'status' => 'success',
            'user' => new UserResource(data_get(getApiUser(), 'profile')),
        ]);
    }

    public function forgot_password(Request $request)
    {
        $input = $request->all();
        $rules = ['email' => "required|email"];
        $validator = Validator::make($input, $rules);
        if ($validator->fails()) {
            return FailedResponse::make(trans('label.forgot_password.error'));
//            throw new HttpResponseException(response()->json(
//                [
//                    'status' => 'error',
//                    'errors' => $validator->errors()->jsonSerialize()
//                ], Response::HTTP_UNPROCESSABLE_ENTITY)
//            );
        } else {
            $arr = [];
            try {
                $response = Password::sendResetLink(['email' => $request->get('email')]);

                switch ($response) {
                    case Password::RESET_LINK_SENT:
                        return SuccessResponse::make(trans('label.forgot_password.email_sent'));
                    case Password::INVALID_USER:
                        return FailedResponse::make(trans('label.forgot_password.error'));
                }
                $arr = array("status" => 400, "message" => $response, "data" => []);
            } catch (\Swift_TransportException $ex) {
                $arr = array("status" => 400, "message" => $ex->getMessage(), "data" => []);
            } catch (Exception $ex) {
                $arr = array("status" => 400, "message" => $ex->getMessage(), "data" => []);
            }
        }
        return response()->json($arr);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );
        if ($status === Password::PASSWORD_RESET) {
            return SuccessResponse::make(trans('label.reset_password.success'));
        } else {
            return FailedResponse::make(trans('label.reset_password.error'));
        }
    }
}
