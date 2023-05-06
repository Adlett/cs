<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
class MatchLeagues extends Model
{
    use HasFactory;
}
