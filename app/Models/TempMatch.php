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
 * @property-read \App\Models\Player|null $ownerPlayer
 * @property int|null $server_id
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereServerId($value)
 * @property string|null $server_ip
 * @property string|null $server_port
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereServerIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TempMatch whereServerPort($value)
 * @mixin \Eloquent
 */
class TempMatch extends Model
{

    protected $fillable = [
        'name',
        'mode',
        'format',
        'password',
        'is_rate',
        'map_id',
    ];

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

    public function ownerPlayer()
    {
        return $this->hasOne(Player::class, 'id', 'owner_player_id');
    }

    public static function formatList()
    {
        return [
            self::FORMAT_BEST_OF_1 => 1,
            self::FORMAT_BEST_OF_3 => 3,
            self::FORMAT_BEST_OF_5 => 5,
        ];
    }

    public static function modeList()
    {
        return [
            self::MODE_1_VS_1 => '1 VS 1',
            self::MODE_3_VS_3 => '3 VS 3',
            self::MODE_5_VS_5 => '5 VS 5',
        ];
    }

    /**
     * returns [$playerId => $pickType]
     * @return array|string[]
     */
    public function getNextVetoePlayerIdAndPickType(): array
    {
        $vetoes = Vetoe::where('match_id', $this->id)->orderBy('id', 'desc')->get();

        $vetoesCount = $vetoes->count();

        $team1Captain = TempTeamPlayer::whereTempTeamId($this->temp_team1_id)->where('is_captain', 1)
            ->value('player_id');

        $team2Captain = TempTeamPlayer::whereTempTeamId($this->temp_team2_id)->where('is_captain', 1)
            ->value('player_id');
        if ($vetoesCount == 0) {
            $pickType = 'ban';
            $playerId = $team1Captain;
            return [$playerId => $pickType];
        }

        if ($vetoesCount < 2) {
            $pickType = 'ban';
            $playerId = $team2Captain;
            return [$playerId => $pickType];
        }

        if ($this->format == TempMatch::FORMAT_BEST_OF_3) {
            if ($vetoesCount < 4) {
                $pickType = 'pick';
                $playerId = $vetoesCount == 2 ? $team1Captain : $team2Captain;
                return [$playerId => $pickType];
            }
            $pickType = 'ban';
            $playerId = $vetoesCount == 2 ? $team1Captain : $team2Captain;
            return [$playerId => $pickType];

        } elseif ($this->format == TempMatch::FORMAT_BEST_OF_5) {
            $pickType = 'pick';
            $playerId = (($vetoesCount % 2) == 1) ? $team1Captain : $team2Captain;
            return [$playerId => $pickType];
        }

        return [];
    }
}
