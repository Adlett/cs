<?php

namespace App\Models;

use App\Contracts\PlayerContract;
use App\Helpers\StatusHelper;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

/**
 * App\Models\Player
 *
 * @OA\Schema (
 *     schema="Player",
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="nickname",
 *      type="string",
 *     description="Ник"
 *  ),
 *     @OA\Property(
 *      property="rating",
 *      type="integer",
 *     description="MMR"
 *  ),
 *     @OA\Property(
 *      property="win_rate",
 *      type="float",
 *     description="Процент побед"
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
 * @OA\Property (
 *      property="steam_id",
 *      type="string",
 *     description="Steam ID"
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
 *  ),
 *
 * )
 * @property int $id
 * @property int|null $user_id
 * @property string $nickname
 * @property int|null $rating MMR
 * @property float|null $win_rate Процент побед
 * @property int|null $country_id Страна
 * @property int|null $city_id Город
 * @property string $steam_id Steam ID
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $team_id
 * @property string|null $name
 * @property string|null $surname
 * @property int $sex
 * @property string|null $birth_date
 * @property int|null $avatar_id
 * @property int $status
 * @property int|null $ban_end_time
 * @property-read mixed $leagues
 * @property-read int|null $tokens_count
 * @method static \Illuminate\Database\Eloquent\Builder|Player newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Player newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Player query()
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereAvatarId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereNickname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereSex($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereSteamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereSurname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereTeamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereWinRate($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read Files|null $avatarModel
 * @property string $external_avatar_url
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereExternalAvatarUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereBanEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Player whereStatus($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Player> $activeFriends
 * @property-read int|null $active_friends_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Player> $waitingFriends
 * @property-read int|null $waiting_friends_count
 * @mixin \Eloquent
 */
class Player extends \Illuminate\Foundation\Auth\User
{
    use HasFactory, HasApiTokens;

    const SEX_MAN = 1;
    const SEX_WOMAN = 2;

    const STATUS_ACTIVE = 1;
    const STATUS_BANNED = 3;


    protected $table = 'players';

    protected $fillable = [
        PlayerContract::FIELD_NICKNAME,
        PlayerContract::FIELD_NAME,
        PlayerContract::FIELD_SURNAME,
        PlayerContract::FIELD_SEX,
//        PlayerContract::FIELD_RATING,
//        PlayerContract::FIELD_WIN_RATE,
        PlayerContract::FIELD_COUNTRY_ID,
        PlayerContract::FIELD_CITY_ID,
        PlayerContract::FIELD_STEAM_ID,
        PlayerContract::FIELD_BIRTH_DATE,
        PlayerContract::FIELD_AVATAR_ID,
        PlayerContract::FIELD_STATUS,
        PlayerContract::FIELD_BAN_END_TIME,
    ];

    protected $guarded = [
        PlayerContract::FIELD_RATING,
        PlayerContract::FIELD_WIN_RATE,
    ];

    protected $hidden = [
        PlayerContract::FIELD_USER_ID,
        PlayerContract::FIELD_UPDATED_AT,
        'laravel_through_key'
    ];

    public function getLeaguesAttribute()
    {
        return $this->hasManyThrough(
            Leagues::class,
            LeaguePlayers::class,
            'player_id',
            'id',
            'id',
            'league_id',
        )->get()->toArray();
    }

    public function getTopPlace()
    {
        $data = Player::query()->select(DB::raw('row_number() over (ORDER BY rating asc) as num, id'))->get()->mapWithKeys(function($item){
            return [$item->id => $item->num];
        });
        return $data[$this->id];
    }

    public static function sexList()
    {
        return [
            self::SEX_MAN => 'Мужской',
            self::SEX_WOMAN => 'Женский',
        ];
    }

    public static function canPlay($id)
    {
        $model = self::find($id);
        if(!$model){
            return false;
        }

        if(TempTeamPlayer::wherePlayerId($id)->where('status', StatusHelper::TEMP_PLAYER_STATUS_APPROVED)->exists()){
            return false;
        }

        if($model->status == self::STATUS_BANNED && $model->ban_end_time > time()){
            return false;
        } elseif ($model->status == self::STATUS_BANNED){
            $model->status = self::STATUS_ACTIVE;
            $model->ban_end_time = null;
            $model->save();
        }

        return true;
        //todo add check for ban, in game and online
    }

    public function avatarModel()
    {
        return $this->hasOne(Files::class, 'id', 'avatar_id');
    }

    public function avatarUrl()
    {
        $avatar = null;
        if($this->avatarModel){
            $avatar = Storage::disk('public')->url(Files::ORIGIN_DIR . $this->avatarModel->file_name);
        } else {
            $avatar = $this->external_avatar_url;
        }

        return $avatar;
    }

    protected static function boot()
    {
        Log::error(\Auth::user());
        parent::boot(); // TODO: Change the autogenerated stub
    }

    public function activeFriends(): BelongsToMany
    {
        return $this->belongsToMany(Player::class, 'friendships', 'player_id', 'friend_id')
            ->where('friendships.status', StatusHelper::STATUS_ACTIVE);
    }

    public function waitingFriends(): BelongsToMany
    {
        return $this->belongsToMany(Player::class, 'friendships', 'friend_id','player_id')
            ->where('friendships.status', StatusHelper::STATUS_WAIT);
    }
}
