<?php

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        Group::firstOrCreate(
            ['slug' => 'members'],
            [
                'name' => 'Members',
                'description' => 'Default group for all registered users.',
                'is_default' => true,
            ]
        );

        Group::firstOrCreate(
            ['slug' => 'trust-level-4'],
            [
                'name' => 'Trust Level 4',
                'description' => 'High trust users with elevated permissions.',
                'is_default' => false,
            ]
        );
    }
}