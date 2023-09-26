<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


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
 */
class TempTeam extends Model
{
    use HasFactory;

    public function players()
    {
        return $this->hasMany(TempTeamPlayer::class, 'temp_team_id', 'id');
    }
}
