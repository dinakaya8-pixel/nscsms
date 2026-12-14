<?php

namespace App\Http\Controllers;

use App\Models\NewsItem;
use Illuminate\Http\RedirectResponse;

class AdminDashboardActionController extends Controller
{
    public function toggleFeaturedNews(NewsItem $newsItem): RedirectResponse
    {
        if (! $newsItem->is_featured) {
            NewsItem::query()
                ->where('is_featured', true)
                ->update(['is_featured' => false]);
        }

        $newsItem->update(['is_featured' => ! $newsItem->is_featured]);

        return back()->with(
            'success',
            $newsItem->is_featured
                ? 'News item marked as featured.'
                : 'Featured news item removed.',
        );
    }
}
