<?php

namespace Tests\Feature\Database\Seeders;

use App\Models\NewsItem;
use Database\Seeders\NewsItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsItemSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_seeder_creates_active_improved_stories_without_duplicates(): void
    {
        $this->seed(NewsItemSeeder::class);
        $this->seed(NewsItemSeeder::class);

        $featured = NewsItem::query()
            ->where('title', '3 Days to Go, NSC Students! The Countdown to a New Semester Begins!')
            ->firstOrFail();

        $this->assertSame(4, NewsItem::query()->count());
        $this->assertSame(1, NewsItem::query()->where('is_featured', true)->count());
        $this->assertSame(4, NewsItem::active()->count());
        $this->assertTrue($featured->is_featured);
        $this->assertNull($featured->expires_at);
        $this->assertStringContainsString('**Important:**', $featured->body);
        $this->assertStringContainsString('- Check your student portal', $featured->body);
        $this->assertDatabaseHas('news_items', [
            'title' => 'Local Industry Partners Promote Cybersecurity Awareness Among IT Students',
            'category' => 'Community Updates',
            'is_featured' => false,
        ]);
        $this->assertDatabaseHas('news_items', [
            'title' => 'NSC Students Showcase Creativity and Community Spirit',
            'category' => 'News',
            'is_featured' => false,
        ]);
        $this->assertDatabaseHas('news_items', [
            'title' => 'Campus Reminders for a Smooth Start of the Semester',
            'category' => 'Announcement',
            'is_featured' => false,
        ]);
    }
}
