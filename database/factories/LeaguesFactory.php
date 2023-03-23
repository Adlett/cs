<?php

namespace Database\Factories;

use App\Models\Leagues;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Leagues>
 */
class LeaguesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => rand(1, 1000),
            'avatar_img_id' => rand(3, 6500),
            'banner_img_id' => rand(3, 6500),
            'start_date' => today(),
//            'end_date' => date()
        ];
    }

    protected static function newFactory()
    {
        return Leagues::new();
    }
}
