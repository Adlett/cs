<?php

namespace Database\Factories;

use App\Models\Matches;
use App\Models\Player;
use App\Models\Vetoe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vetoe>
 */
class VetoesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $maps = [
            'de_mirage',
            'de_nuke',
            'de_ancient',
        ];

        shuffle($maps);


        $banOrPick = ['BAN', 'PICK'];
        shuffle($banOrPick);

        //$i = rand(0, 1);

        $player = Player::first();
        return [
            'player_id' => $player->id,
            'team_id' => $player->team_id,
            'match_id' => data_get(Matches::first('id'), 'id'),
            'map' => $maps[0],
            'ban_or_pick' => $banOrPick[0],
        ];
    }

    protected static function newFactory()
    {
        return Vetoe::new();
    }
}
