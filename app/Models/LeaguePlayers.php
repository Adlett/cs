<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
class LeaguePlayers extends Model
{
    use HasFactory;
}
