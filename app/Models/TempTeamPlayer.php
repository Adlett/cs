<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
 * @mixin \Eloquent
 */
class TempTeamPlayer extends Model
{
    use HasFactory;
}
