<?php

// @formatter:off
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * App\Models\Basket
 *
 * @property int $id
 * @property int $player_id
 * @property int|null $administrator_id ID игрока, который пригласил в игру
 * @property int $match_id для группирования
 * @property int $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Basket newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Basket newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Basket query()
 * @method static \Illuminate\Database\Eloquent\Builder|Basket whereAdministratorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Basket whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Basket whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Basket whereMatchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Basket wherePlayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Basket whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Basket whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Basket extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\City
 *
 * @property int $id
 * @property string $name
 * @property int $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|City newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|City newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|City query()
 * @method static \Illuminate\Database\Eloquent\Builder|City whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|City whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|City whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|City whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|City whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class City extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Country
 *
 * @property int $id
 * @property string $name
 * @property int $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Country newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Country newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Country query()
 * @method static \Illuminate\Database\Eloquent\Builder|Country whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Country whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Country whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Country whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Country whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Country extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Files
 *
 * @property int $id
 * @property int $type file, image etc.
 * @property string $file_name название файла в системе
 * @property string|null $origin_name Наименование файла на утройстве клиента
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Files newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Files newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Files query()
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereOriginName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Files whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Files extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Friendship
 *
 * @property int $id
 * @property int $player_id
 * @property int $friend_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Friendship newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Friendship newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Friendship query()
 * @method static \Illuminate\Database\Eloquent\Builder|Friendship whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Friendship whereFriendId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Friendship whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Friendship wherePlayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Friendship whereUpdatedAt($value)
 * @property int $status
 * @method static \Illuminate\Database\Eloquent\Builder|Friendship whereStatus($value)
 * @mixin \Eloquent
 */
	class Friendship extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Invite
 *
 * @property int $id
 * @property int $player_id
 * @property int $inviter_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Invite newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Invite newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Invite query()
 * @method static \Illuminate\Database\Eloquent\Builder|Invite whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invite whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invite whereInviterId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invite wherePlayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invite whereUpdatedAt($value)
 * @property int $status
 * @property-read \App\Models\Player|null $inviter
 * @property-read \App\Models\Player|null $player
 * @method static \Illuminate\Database\Eloquent\Builder|Invite whereStatus($value)
 * @mixin \Eloquent
 */
	class Invite extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\LeaguePlayers
 *
 * @property int $id
 * @property int $league_id leagues.id
 * @property int $player_id players.id
 * @property float $win_rate % Побед
 * @property int $league_points Очки лиги
 * @property int $prize_points Призовые очки
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\LeaguePlayersFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers query()
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers whereLeagueId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers whereLeaguePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers wherePlayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers wherePrizePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LeaguePlayers whereWinRate($value)
 * @mixin \Eloquent
 */
	class LeaguePlayers extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Leagues
 *
 * @OA\Schema (
 *     schema="League",
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="name",
 *      type="string",
 *     description="Название"
 *  ),
 *     @OA\Property(
 *      property="banner_img_id",
 *      type="integer",
 *     description="ссылка на баннер"
 *  ),
 * @OA\Property (
 *      property="avatar_img_id",
 *      type="integer",
 *     description="ссылка на аватар"
 *  ),
 * @OA\Property (
 *      property="mode",
 *      type="integer",
 *     description="режим (5vs5)"
 *  ),
 * @OA\Property (
 *      property="prize_fund",
 *      type="integer",
 *     description="призовой фонд"
 *  ),
 * @OA\Property (
 *      property="start_date",
 *      type="date",
 *     description="дата начала"
 *  ),
 * @OA\Property (
 *      property="end_date",
 *      type="date",
 *     description="дата окнчания"
 *  ),
 * @OA\Property (
 *      property="restrictions",
 *      type="integer",
 *     description="ограничения"
 *  ),
 * @OA\Property (
 *      property="status",
 *      type="integer",
 *     description="Статус"
 *  ),
 * @OA\Property (
 *      property="description",
 *      type="string",
 *     description="описание"
 *  ),
 * @OA\Property (
 *      property="organizer",
 *      type="string",
 *     description="организатор"
 *  ),
 * @OA\Property (
 *      property="players",
 *     type="array",
 *     readOnly=true,
 *     @OA\Items(
 *          ref="#components/schemas/Player"
 *     )
 *  )
 * )
 * @property int $id
 * @property string $name
 * @property string|null $banner_url
 * @property string|null $avatar_url
 * @property int|null $mode Режим
 * @property int|null $prize_fund Призовой фонд
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $restrictions Ограничения
 * @property int|null $status
 * @property string|null $description
 * @property string|null $organizer Организатор
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\LeaguesFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues query()
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereAvatarImgId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereBannerImgId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereOrganizer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues wherePrizeFund($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereRestrictions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereUpdatedAt($value)
 * @mixin \Eloquent
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereAvatarUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leagues whereBannerUrl($value)
 */
	class Leagues extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Map
 *
 * @property int $id
 * @property string $name
 * @property string $display_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Map newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Map newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Map query()
 * @method static \Illuminate\Database\Eloquent\Builder|Map whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Map whereDisplayName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Map whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Map whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Map whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Map extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\MatchLeagues
 *
 * @property int $id
 * @property int $match_id matches.is
 * @property int $league_id leagues.is
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|MatchLeagues newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchLeagues newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchLeagues query()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchLeagues whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchLeagues whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchLeagues whereLeagueId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchLeagues whereMatchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchLeagues whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class MatchLeagues extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\MatchPlayer
 *
 * @property int $id
 * @property int $match_id matches.is
 * @property int $player_id players.is
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayer query()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayer whereMatchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayer wherePlayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayer whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class MatchPlayer extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\MatchPlayers
 *
 * @property int $id
 * @property int $match_id matches.is
 * @property int $player_id players.is
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayers newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayers newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayers query()
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayers whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayers whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayers whereMatchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayers wherePlayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MatchPlayers whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class MatchPlayers extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Matches
 *
 * @OA\Schema (
 *     schema="Match",
 *     required={"mode", "region_id"},
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="mode",
 *      type="integer",
 *     description="Режим"
 *  ),
 *     @OA\Property(
 *      property="region_id",
 *      type="integer",
 *     description="Регион"
 *  ),
 *     @OA\Property(
 *      property="format",
 *      type="integer",
 *     description="Формат"
 *  ),
 * @OA\Property (
 *      property="ip_address",
 *      type="string",
 *     description="IP адрес"
 *  ),
 * @OA\Property (
 *      property="team1_id",
 *      type="integer",
 *     description="Команда 1"
 *  ),
 * @OA\Property (
 *      property="team2_id",
 *      type="integer",
 *     description="Команда 2"
 *  ),
 *     @OA\Property(
 *      property="status",
 *      type="integer",
 *     description="Статус"
 *  ),
 * )
 * @property int $id
 * @property int $mode Режим
 * @property int $region_id Регион
 * @property int $format Формат
 * @property string|null $ip_address
 * @property int $status
 * @property int|null $team1_id teams.id
 * @property int|null $team2_id teams.id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\MatchesFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Matches newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Matches newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Matches query()
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereRegionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereTeam1Id($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereTeam2Id($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Matches whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Matches extends \Eloquent {}
}

namespace App\Models{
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
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Player> $activeFriends
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Player> $waitingFriends
 */
	class Player extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Team
 *
 * @OA\Schema (
 *     schema="Team",
 *     required={"name"},
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="name",
 *      type="string",
 *     description="Наименование"
 *  ),
 *     @OA\Property(
 *      property="avatar_img_id",
 *      type="integer",
 *     description="Аватар"
 *  ),
 *     @OA\Property(
 *      property="banner_img_id",
 *      type="integer",
 *     description="Баннер"
 *  ),
 *     @OA\Property(
 *      property="country_id",
 *      type="integer",
 *     description="Страна"
 *  ),
 *     @OA\Property(
 *      property="players",
 *     type="array",
 *     readOnly=true,
 *     @OA\Items(
 *          ref="#components/schemas/Player"
 *     )
 *  )
 * )
 * @property int $id
 * @property string $name
 * @property int $country_id
 * @property int $avatar_img_id
 * @property int $banner_img_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $players
 * @method static \Database\Factories\TeamFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Team newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Team newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Team query()
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereAvatarImgId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereBannerImgId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Team whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Team extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TempMatch
 *
 * @property int $id
 * @property int $status
 * @property int|null $temp_team1_id
 * @property int|null $temp_team2_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch query()
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereTempTeam1Id($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereTempTeam2Id($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereUpdatedAt($value)
 * @property int $format
 * @property string|null $password
 * @property int $is_rate
 * @property int|null $owner_player_id
 * @property int $mode
 * @property int|null $map_id
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereIsRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereMapId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereOwnerPlayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch wherePassword($value)
 * @property string|null $name
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereName($value)
 * @property int|null $remote_id
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereRemoteId($value)
 * @property-read \App\Models\TempTeam|null $team1
 * @property-read \App\Models\TempTeam|null $team2
 * @property-read \App\Models\Player|null $ownerPlayer
 * @property int|null $server_id
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereServerId($value)
 * @property string|null $server_ip
 * @property string|null $server_port
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereServerIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereServerPort($value)
 * @mixin \Eloquent
 */
	class TempMatch extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TempTeam
 *
 * @property int $id
 * @property string|null $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeam newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeam newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeam query()
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeam whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeam whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeam whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeam whereUpdatedAt($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TempTeamPlayer> $players
 * @property-read int|null $players_count
 * @property int|null $remote_id
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeam whereRemoteId($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TempTeamPlayer> $players
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TempTeamPlayer> $players
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TempTeamPlayer> $players
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TempTeamPlayer> $players
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TempTeamPlayer> $players
 * @mixin \Eloquent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TempTeamPlayer> $players
 */
	class TempTeam extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TempTeamPlayer
 *
 * @property int $id
 * @property int $temp_team_id
 * @property int $player_id
 * @property int|null $administrator_id ID игрока, который пригласил
 * @property int $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer query()
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer whereAdministratorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer wherePlayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer whereTempTeamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer whereUpdatedAt($value)
 * @property int $temp_match_id
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer whereTempMatchId($value)
 * @property-read \App\Models\Player|null $player
 * @property-read \App\Models\TempMatch|null $tempMatch
 * @property-read \App\Models\TempTeam|null $team
 * @property int $is_captain
 * @method static \Illuminate\Database\Eloquent\Builder|TempTeamPlayer whereIsCaptain($value)
 * @mixin \Eloquent
 */
	class TempTeamPlayer extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TournamentTeams
 *
 * @property int $id
 * @property int $tournament_id tournaments.id
 * @property int $team_id teams.id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams query()
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams whereTeamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams whereTournamentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class TournamentTeams extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Tournaments
 *
 * @OA\Schema (
 *     schema="Tournament",
 *     required={"name"},
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="name",
 *      type="string",
 *     description="Наименование"
 *  ),
 *     @OA\Property(
 *      property="banner_img_id",
 *      type="integer",
 *     description="Баннер"
 *  ),
 *     @OA\Property(
 *      property="start_date",
 *      type="datetime",
 *     description="Дата начала"
 *  ),
 * @OA\Property (
 *      property="end_date",
 *      type="datetime",
 *     description="Дата конца"
 *  ),
 * @OA\Property (
 *      property="status",
 *      type="integer",
 *     description="Статус"
 *  ),
 * @OA\Property (
 *      property="description",
 *      type="string",
 *     description="Описание"
 *  )
 * )
 * @property int $id
 * @property string $name
 * @property int|null $banner_img_id files.id
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $status
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\TournamentsFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments query()
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereBannerImgId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tournaments whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Tournaments extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $surname
 * @property string $remember_token
 * @property string $password
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereSurname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @mixin \Eloquent
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Vetoe
 *
 * @OA\Schema (
 *     schema="Vetoe",
 *     required={"mode", "region_id"},
 *     @OA\Property(
 *      property="id",
 *      type="integer",
 *     readOnly=true,
 *     description="идентификатор"
 *  ),
 *     @OA\Property(
 *      property="team_id",
 *      type="integer",
 *     description="Команда"
 *  ),
 *     @OA\Property(
 *      property="player_id",
 *      type="integer",
 *     description="Игрок"
 *  ),
 *     @OA\Property(
 *      property="match_id",
 *      type="integer",
 *     description="Матч"
 *  ),
 * @OA\Property (
 *      property="map",
 *      type="string",
 *     description="Карта"
 *  ),
 * @OA\Property (
 *      property="ban_or_pick",
 *      type="string",
 *     description="Запрет или голосование ('ban', 'pick')",
 *     enum={"ban", "pick"}
 *  ),
 * )
 * @property int $id
 * @property int|null $team_id
 * @property int|null $player_id
 * @property int|null $match_id
 * @property string|null $map
 * @property string $ban_or_pick
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\VetoeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe query()
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereBanOrPick($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereMap($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereMatchId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe wherePlayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereTeamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereUpdatedAt($value)
 * @property int|null $remote_id
 * @method static \Illuminate\Database\Eloquent\Builder|Vetoe whereRemoteId($value)
 * @mixin \Eloquent
 */
	class Vetoe extends \Eloquent {}
}

