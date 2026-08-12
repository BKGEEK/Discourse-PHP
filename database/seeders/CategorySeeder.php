<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $general = Category::create([
            'name' => 'General',
            'slug' => 'general',
            'description' => 'General discussion about anything and everything.',
            'color' => '0044CC',
            'text_color' => 'FFFFFF',
            'sort_order' => 0,
        ]);

        Category::create([
            'name' => 'Announcements',
            'slug' => 'announcements',
            'description' => 'Official announcements and news.',
            'parent_id' => $general->id,
            'color' => 'CC0000',
            'text_color' => 'FFFFFF',
            'sort_order' => 0,
        ]);

        Category::create([
            'name' => 'Feedback',
            'slug' => 'feedback',
            'description' => 'Share your feedback and suggestions.',
            'parent_id' => $general->id,
            'color' => '0088CC',
            'text_color' => 'FFFFFF',
            'sort_order' => 1,
        ]);

        $tech = Category::create([
            'name' => 'Technology',
            'slug' => 'technology',
            'description' => 'Discussions about technology, programming, and gadgets.',
            'color' => '10B981',
            'text_color' => 'FFFFFF',
            'sort_order' => 1,
        ]);

        Category::create([
            'name' => 'PHP / Laravel',
            'slug' => 'php-laravel',
            'description' => 'PHP and Laravel framework discussions.',
            'parent_id' => $tech->id,
            'color' => 'F59E0B',
            'text_color' => 'FFFFFF',
            'sort_order' => 0,
        ]);

        Category::create([
            'name' => 'DevOps',
            'slug' => 'devops',
            'description' => 'Deployment, servers, and infrastructure.',
            'parent_id' => $tech->id,
            'color' => '6366F1',
            'text_color' => 'FFFFFF',
            'sort_order' => 1,
        ]);

        Category::create([
            'name' => 'Off Topic',
            'slug' => 'off-topic',
            'description' => 'Anything not covered in other categories.',
            'color' => '8B5CF6',
            'text_color' => 'FFFFFF',
            'sort_order' => 2,
        ]);
    }
}