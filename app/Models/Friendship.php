<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
class Friendship extends Model
{
    protected $fillable = [
        'player_id',
        'friend_id',
        'status',
    ];

    use HasFactory;
}
