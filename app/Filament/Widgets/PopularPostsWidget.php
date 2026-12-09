<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PostResource;
use App\Models\Post;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class PopularPostsWidget extends TableWidget
{
    protected static ?string $heading = '5 Berita Terpopuler';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Post::query()
                    ->published()
                    ->with(['category', 'author'])
                    ->orderByDesc('views_count')
                    ->limit(5)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Berita')
                    ->url(fn (Post $record): string => PostResource::getUrl('edit', ['record' => $record]))
                    ->weight('bold')
                    ->limit(65),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge(),
                TextColumn::make('author.name')
                    ->label('Penulis'),
                TextColumn::make('views_count')
                    ->label('Dibaca')
                    ->numeric(),
                TextColumn::make('published_at')
                    ->label('Tayang')
                    ->dateTime('d M Y H:i'),
            ]);
    }
}
