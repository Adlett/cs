<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\TournamentTeams
 *
 * @property int $id
 * @property int $tournament_id tournaments.id
 * @property int $team_id teams.id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams query()
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams whereTeamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams whereTournamentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TournamentTeams whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class TournamentTeams extends Model
{
    use HasFactory;
}
