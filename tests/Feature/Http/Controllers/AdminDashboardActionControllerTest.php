<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\NewsItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardActionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_feature_toggle_marks_news_featured_and_clears_existing_feature(): void
    {
        $this->actingAsAdmin();

        $previousFeatured = NewsItem::create([
            'title' => 'Previous Featured',
            'excerpt' => 'Previous excerpt',
            'category' => 'News',
            'image_path' => 'images/previous.jpg',
            'is_featured' => true,
            'published_date' => '2026-12-01',
        ]);
        $target = NewsItem::create([
            'title' => 'Target News',
            'excerpt' => 'Target excerpt',
            'category' => 'News',
            'image_path' => 'images/target.jpg',
            'is_featured' => false,
            'published_date' => '2026-12-02',
        ]);

        $this->from(route('admin.test'))
            ->patch(route('admin.news.featured', $target))
            ->assertRedirect(route('admin.test'))
            ->assertSessionHas('success', 'News item marked as featured.');

        $this->assertDatabaseHas('news_items', [
            'id' => $previousFeatured->id,
            'is_featured' => false,
        ]);
        $this->assertDatabaseHas('news_items', [
            'id' => $target->id,
            'is_featured' => true,
        ]);
    }

    public function test_feature_toggle_unfeatures_current_news_item(): void
    {
        $this->actingAsAdmin();

        $featured = NewsItem::create([
            'title' => 'Featured News',
            'excerpt' => 'Featured excerpt',
            'category' => 'News',
            'image_path' => 'images/featured.jpg',
            'is_featured' => true,
            'published_date' => '2026-12-02',
        ]);

        $this->from(route('admin.test'))
            ->patch(route('admin.news.featured', $featured))
            ->assertRedirect(route('admin.test'))
            ->assertSessionHas('success', 'Featured news item removed.');

        $this->assertDatabaseHas('news_items', [
            'id' => $featured->id,
            'is_featured' => false,
        ]);
    }
}
