<?php

namespace Database\Seeders;

use App\Models\DemoArticle;
use Illuminate\Database\Seeder;

class DemoArticleSeeder extends Seeder
{
    public function run(): void
    {
        DemoArticle::query()->updateOrCreate(
            ['slug' => 'welcome-article'],
            [
                'title' => 'Welcome article',
                'status' => 'draft',
                'body' => 'Edit this article and leave the field. The unsaved changes bar should appear with Discard and Save.',
            ],
        );
    }
}
