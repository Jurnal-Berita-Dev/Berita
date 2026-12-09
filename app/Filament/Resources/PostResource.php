<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-newspaper';

    protected static string | UnitEnum | null $navigationGroup = 'Redaksi';

    protected static ?string $navigationLabel = 'Berita';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)
                ->columnSpanFull()
                ->schema([
                    Section::make('Naskah Berita')
                        ->columnSpan(2)
                        ->schema([
                            TextInput::make('title')
                                ->label('Judul Berita')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                    if ($operation === 'create' && filled($state)) {
                                        $set('slug', Str::slug($state));
                                    }
                                }),
                            TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true),
                            Textarea::make('excerpt')
                                ->label('Ringkasan / Lead')
                                ->rows(3)
                                ->maxLength(400),
                            RichEditor::make('content')
                                ->label('Isi Berita')
                                ->required()
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('posts/attachments')
                                ->columnSpanFull(),
                        ]),

                    Grid::make(1)
                        ->columnSpan(1)
                        ->schema([
                            Section::make('Publikasi')
                                ->schema([
                                    Select::make('status')
                                        ->label('Status')
                                        ->options([
                                            Post::STATUS_DRAFT => 'Draft',
                                            Post::STATUS_SCHEDULED => 'Terjadwal',
                                            Post::STATUS_PUBLISHED => 'Tayang (Published)',
                                        ])
                                        ->default(Post::STATUS_DRAFT)
                                        ->required(),
                                    DateTimePicker::make('published_at')
                                        ->label('Waktu Tayang (WIB)')
                                        ->default(now())
                                        ->seconds(false),
                                    Toggle::make('is_headline')
                                        ->label('Berita Utama (Headline)')
                                        ->default(false),
                                    Toggle::make('is_breaking')
                                        ->label('Tampilkan di Ticker Terkini')
                                        ->default(false),
                                ]),

                            Section::make('Klasifikasi & Redaksi')
                                ->schema([
                                    Select::make('category_id')
                                        ->label('Kategori')
                                        ->relationship('category', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->required(),
                                    Select::make('tags')
                                        ->label('Tag / Topik')
                                        ->relationship('tags', 'name')
                                        ->multiple()
                                        ->searchable()
                                        ->preload(),
                                    Select::make('author_id')
                                        ->label('Penulis / Reporter')
                                        ->relationship('author', 'name')
                                        ->default(fn () => auth()->id())
                                        ->searchable()
                                        ->preload()
                                        ->required(),
                                    Select::make('editor_id')
                                        ->label('Editor')
                                        ->relationship('editor', 'name')
                                        ->searchable()
                                        ->preload(),
                                ]),

                            Section::make('Foto Utama')
                                ->schema([
                                    FileUpload::make('thumbnail')
                                        ->label('Thumbnail (16:9)')
                                        ->image()
                                        ->disk('public')
                                        ->directory('posts')
                                        ->imageEditor(),
                                    TextInput::make('thumbnail_caption')
                                        ->label('Keterangan Foto / Kredit')
                                        ->maxLength(255),
                                ]),

                            Section::make('SEO & Media Sosial')
                                ->collapsed()
                                ->schema([
                                    TextInput::make('meta_title')
                                        ->label('Meta Title')
                                        ->maxLength(160),
                                    Textarea::make('meta_description')
                                        ->label('Meta Description')
                                        ->rows(3)
                                        ->maxLength(300),
                                ]),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail_url')
                    ->label('Foto')
                    ->square(),
                TextColumn::make('title')
                    ->label('Judul Berita')
                    ->searchable()
                    ->sortable()
                    ->limit(55)
                    ->wrap()
                    ->weight('bold'),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),
                TextColumn::make('author.name')
                    ->label('Penulis')
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Post::STATUS_PUBLISHED => 'success',
                        Post::STATUS_SCHEDULED => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        Post::STATUS_PUBLISHED => 'Tayang',
                        Post::STATUS_SCHEDULED => 'Terjadwal',
                        default => 'Draft',
                    }),
                IconColumn::make('is_headline')
                    ->label('Headline')
                    ->boolean(),
                TextColumn::make('views_count')
                    ->label('Dibaca')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('published_at')
                    ->label('Tayang')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                SelectFilter::make('status')
                    ->options([
                        Post::STATUS_DRAFT => 'Draft',
                        Post::STATUS_SCHEDULED => 'Terjadwal',
                        Post::STATUS_PUBLISHED => 'Tayang',
                    ]),
                TernaryFilter::make('is_headline')
                    ->label('Headline'),
                TernaryFilter::make('is_breaking')
                    ->label('Ticker Terkini'),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Post $record): string => route('posts.show', $record->slug))
                    ->openUrlInNewTab()
                    ->visible(fn (Post $record): bool => $record->status === Post::STATUS_PUBLISHED),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
