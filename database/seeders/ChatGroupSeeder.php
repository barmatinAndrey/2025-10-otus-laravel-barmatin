<?php

namespace Database\Seeders;

use App\Models\ChatGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChatGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ChatGroup::factory()->count(10)->hasUsers(3)->create();
    }
}
