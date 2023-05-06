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
 * @mixin \Eloquent
 */
class TempMatch extends Model
{
    use HasFactory;
}
