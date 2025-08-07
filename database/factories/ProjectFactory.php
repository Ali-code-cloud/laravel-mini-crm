<?php

namespace Database\Factories;

use App\Enum\ProjectStatusEnum;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $users = User::pluck('id');
        $clients = Client::pluck('id');

        return [
            'title' => $this->faker ->sentence(3),
            'description' => $this->faker->paragraph,
            'status' => $this->faker->randomElement(ProjectStatusEnum::cases())->value,
            'deadline_at' => now()->addDays(rand(1, 30))->format('Y-m-d'),
            'user_id'=>$users->random(),
            'client_id' => $clients->random(),
        ];
    }
}
