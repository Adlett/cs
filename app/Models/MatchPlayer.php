<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
class MatchPlayer extends Model
{
    use HasFactory;
}
