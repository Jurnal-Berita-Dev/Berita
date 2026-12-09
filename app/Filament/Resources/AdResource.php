<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdResource\Pages;
use App\Models\Ad;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class AdResource extends Resource
{
    protected static ?string $model = Ad::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-megaphone';

    protected static string | UnitEnum | null $navigationGroup = 'Monetisasi';

    protected static ?string $navigationLabel = 'Slot Iklan';

    protected static ?string $modelLabel = 'Slot Iklan';

    protected static ?string $pluralModelLabel = 'Slot Iklan';

    protected static ?int $navigationSort = 1;

    public static function positionLabels(): array
    {
        return [
            Ad::POSITION_HEADER => 'Header Leaderboard (728×90)',
            Ad::POSITION_BELOW_HEADLINE => 'Bawah Headline (970×110)',
            Ad::POSITION_SIDEBAR_TOP => 'Sidebar Atas (300×250)',
            Ad::POSITION_SIDEBAR_BOTTOM => 'Sidebar Bawah (300×250)',
            Ad::POSITION_IN_ARTICLE => 'Tengah Artikel (In-Article)',
            Ad::POSITION_FOOTER => 'Footer Banner',
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Slot Iklan')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Kampanye / Sponsor')
                        ->required()
                        ->maxLength(150),
                    Select::make('position')
                        ->label('Posisi Slot')
                        ->options(self::positionLabels())
                        ->required(),
                    Select::make('type')
                        ->label('Jenis Iklan')
                        ->options(function (): array {
                            $options = [
                                Ad::TYPE_IMAGE => 'Banner Gambar',
                            ];

                            if (auth()->user()?->isSuperAdmin()) {
                                $options[Ad::TYPE_SCRIPT] = 'Kode Script / HTML (AdSense — Khusus Super Admin)';
                            }

                            return $options;
                        })
                        ->default(Ad::TYPE_IMAGE)
                        ->live()
                        ->required(),
                    TextInput::make('sort_order')
                        ->label('Prioritas / Urutan')
                        ->numeric()
                        ->default(0),
                ]),

            Section::make('Konten Banner Gambar')
                ->visible(fn (Get $get): bool => ($get('type') ?? Ad::TYPE_IMAGE) === Ad::TYPE_IMAGE)
                ->columns(2)
                ->schema([
                    FileUpload::make('image_path')
                        ->label('Gambar Banner')
                        ->image()
                        ->disk('public')
                        ->directory('ads')
                        ->columnSpanFull(),
                    TextInput::make('target_url')
                        ->label('URL Tujuan Saat Diklik')
                        ->placeholder('https://... atau /halaman/kontak')
                        ->maxLength(255),
                    TextInput::make('alt_text')
                        ->label('Teks Alternatif (Alt)')
                        ->maxLength(150),
                    Toggle::make('open_new_tab')
                        ->label('Buka di Tab Baru')
                        ->default(true),
                ]),

            Section::make('Kode Script / Ad Network (Khusus Super Admin)')
                ->visible(fn (Get $get): bool => auth()->user()?->isSuperAdmin() && $get('type') === Ad::TYPE_SCRIPT)
                ->schema([
                    Textarea::make('script_code')
                        ->label('Kode HTML / JavaScript')
                        ->rows(6)
                        ->helperText('Hanya Super Admin yang dapat mengelola kode script pihak ketiga seperti Google AdSense.'),
                ]),

            Section::make('Jadwal Tayang')
                ->columns(3)
                ->schema([
                    DateTimePicker::make('starts_at')
                        ->label('Mulai Tayang')
                        ->seconds(false),
                    DateTimePicker::make('ends_at')
                        ->label('Berakhir Tayang')
                        ->seconds(false),
                    Toggle::make('is_active')
                        ->label('Status Aktif')
                        ->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Kampanye / Sponsor')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('position')
                    ->label('Posisi')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::positionLabels()[$state] ?? $state),
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => $state === Ad::TYPE_SCRIPT ? 'warning' : 'info')
                    ->formatStateUsing(fn (string $state): string => $state === Ad::TYPE_SCRIPT ? 'Script' : 'Gambar'),
                TextColumn::make('clicks_count')
                    ->label('Total Klik')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ends_at')
                    ->label('Berakhir')
                    ->dateTime('d M Y')
                    ->placeholder('Tanpa batas'),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('position')
            ->filters([
                SelectFilter::make('position')
                    ->label('Posisi Slot')
                    ->options(self::positionLabels()),
            ])
            ->recordActions([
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
            'index' => Pages\ListAds::route('/'),
            'create' => Pages\CreateAd::route('/create'),
            'edit' => Pages\EditAd::route('/{record}/edit'),
        ];
    }
}
