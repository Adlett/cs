<?php

namespace Database\Factories;

use App\Models\LeaguePlayers;
use App\Models\Leagues;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeaguePlayers>
 */
class LeaguePlayersFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'win_rate' => rand(1, 10),
            'avatar_img_id' => rand(3, 65),
            'banner_img_id' => rand(3, 65),
            'start_date' => today(),
//            'end_date' => date()
        ];
    }

    protected static function newFactory()
    {
        return LeaguePlayers::new();
    }
}
