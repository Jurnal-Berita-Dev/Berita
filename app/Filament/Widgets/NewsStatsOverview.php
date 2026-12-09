<?php

namespace App\Filament\Widgets;

use App\Models\Ad;
use App\Models\Category;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NewsStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $publishedCount = Post::query()->published()->count();
        $draftCount = Post::query()->where('status', Post::STATUS_DRAFT)->count();
        $totalViews = (int) Post::query()->sum('views_count');
        $activeAds = Ad::query()->active()->count();
        $totalAdClicks = (int) Ad::query()->sum('clicks_count');

        return [
            Stat::make('Berita Tayang', number_format($publishedCount, 0, ',', '.'))
                ->description("{$draftCount} naskah draft")
                ->color('success'),
            Stat::make('Total Pembaca (Views)', number_format($totalViews, 0, ',', '.'))
                ->description('Akumulasi semua artikel')
                ->color('danger'),
            Stat::make('Kategori Aktif', (string) Category::query()->active()->count())
                ->description('Rubrik tampil di navigasi')
                ->color('info'),
            Stat::make('Iklan Aktif', (string) $activeAds)
                ->description(number_format($totalAdClicks, 0, ',', '.') . ' total klik iklan')
                ->color('warning'),
        ];
    }
}
