<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
 * @property int|null $server_id
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereServerId($value)
 * @mixin \Eloquent
 */
class TempMatch extends Model
{

    const FORMAT_BEST_OF_1 = 1;
    const FORMAT_BEST_OF_3 = 3;
    const FORMAT_BEST_OF_5 = 5;

    const MODE_5_VS_5 = 10;
    const MODE_3_VS_3 = 20;
    const MODE_1_VS_1 = 30;

    use HasFactory;

    public function team1()
    {
        return $this->hasOne(TempTeam::class, 'id', 'temp_team1_id');
    }

    public function team2()
    {
        return $this->hasOne(TempTeam::class, 'id', 'temp_team2_id');
    }
}
