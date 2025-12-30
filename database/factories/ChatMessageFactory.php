<?php

namespace Database\Factories;

use App\Models\ChatGroup;
use App\Models\ChatGroupUser;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Log;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ChatMessage>
 */
class ChatMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $chatGroup = ChatGroup::all()->random();
        $userIds = ChatGroupUser::all()
            ->where('chat_group_id', '==', $chatGroup->id)->pluck('user_id')->toArray();

        return [
            "send_time" => $this->faker->dateTimeBetween('-1 years'),
            "author_id" => User::all()->whereIn('id', $userIds)->random(),
            "chat_group_id" => $chatGroup,
            "message" => $this->faker->realText(),
        ];
    }
}
