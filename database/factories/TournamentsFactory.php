<?php

namespace Database\Factories;

use App\Models\Tournaments;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tournaments>
 */
class TournamentsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => rand(1, 10),
            'banner_img_id' => rand(3, 65),
        ];
    }

    protected static function newFactory()
    {
        return Tournaments::new();
    }
}
