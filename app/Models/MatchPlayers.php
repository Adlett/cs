<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
class MatchPlayers extends Model
{
    use HasFactory;
}
