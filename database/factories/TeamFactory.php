<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => rand(1, 100),
            'country_id' => rand(2, 5600),
            'avatar_img_id' => rand(3, 6500),
            'banner_img_id' => rand(3, 6500),
        ];
    }

    protected static function newFactory()
    {
        return Team::new();
    }
}
