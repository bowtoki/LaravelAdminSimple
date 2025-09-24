<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Video>
 */
class VideoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    return [
        'name' => $this->faker->sentence(),
        'description' => $this->faker->paragraph(),
        'status' => Video::STATUS_DRAFT,
        'url' => 'videos/' . $this->faker->word() . '.mp4',
        'user_id' => User::factory(),
    ];
}

}
