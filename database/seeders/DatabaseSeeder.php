<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\Blog;
use App\Models\Home;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Home::query()->updateOrCreate(
            ['title' => 'Hello, I am Jonathan Adriel Livanno'],
            [
                'subtitle' => 'Developer in progress',
                'description' => 'I enjoy learning technology, building projects, and turning ideas into real-world applications.',
                'image' => 'image/Pfp.PNG',
                'button_text' => 'Get To Know Me',
            ]
        );

        About::query()->firstOrCreate(
            ['slug' => 'about-me'],
            [
                'name' => 'About Me',
                'description' => 'Hey, I am a developer in progress, driven by curiosity and a passion for technology.',
                'body' => 'From writing code to experimenting with AI, I enjoy learning, building, and refining ideas into real-world projects. Every project is an opportunity to push boundaries and become better at what I do.',
            ]
        );

        $blogs = [
            [
                'title' => 'My Journey into Web Development',
                'slug' => 'my-journey-into-web-development',
                'category' => 'Development',
                'excerpt' => 'A look at how curiosity turned into a passion for building websites and applications.',
                'body' => 'Learning web development is a process of experimenting, solving problems, and improving one project at a time. I am documenting that process as I continue to grow.',
            ],
            [
                'title' => 'Learning by Building Projects',
                'slug' => 'learning-by-building-projects',
                'category' => 'Learning',
                'excerpt' => 'Why hands-on projects make new programming concepts easier to understand.',
                'body' => 'Small projects give me a place to apply new ideas, learn from mistakes, and gradually build confidence with the tools I use.',
            ],
            [
                'title' => 'Exploring Technology and AI',
                'slug' => 'exploring-technology-and-ai',
                'category' => 'Technology',
                'excerpt' => 'Exploring how emerging technology can help turn ideas into useful experiences.',
                'body' => 'I enjoy exploring new technology with a practical mindset: understand the problem first, then experiment with tools that can help solve it.',
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::query()->firstOrCreate(['slug' => $blog['slug']], $blog);
        }
    }
}
