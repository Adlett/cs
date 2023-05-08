<?php

namespace App\Models;

use App\Helpers\StatusHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
class Invite extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_id'
    ];

    public static function statusList()
    {
        return [
            StatusHelper::INVITE_STATUS_NEW => 'Ожидает',
            StatusHelper::INVITE_STATUS_APPROVED => 'Принят',
            StatusHelper::INVITE_STATUS_DECLINED => 'Отклонен',
        ];
    }

    public function inviter()
    {
        return $this->hasOne(Player::class, 'id', 'inviter_id');
    }

    public function player()
    {
        return $this->hasOne(Player::class, 'id', 'player_id');
    }
}
