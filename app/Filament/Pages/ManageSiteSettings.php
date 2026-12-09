<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSiteSettings extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string | UnitEnum | null $navigationGroup = 'Sistem';

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs Global';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isSuperAdmin();
    }

    public function mount(): void
    {
        $settings = SiteSetting::query()->first();

        $this->form->fill([
            'site_name' => $settings?->site_name ?? config('app.name'),
            'tagline' => $settings?->tagline,
            'contact_email' => $settings?->contact_email,
            'phone' => $settings?->phone,
            'address' => $settings?->address,
            'default_meta_description' => $settings?->default_meta_description,
            'footer_about' => $settings?->footer_about,
            'social_links' => [
                'facebook' => $settings?->social_links['facebook'] ?? '',
                'instagram' => $settings?->social_links['instagram'] ?? '',
                'youtube' => $settings?->social_links['youtube'] ?? '',
                'x' => $settings?->social_links['x'] ?? '',
                'whatsapp' => $settings?->social_links['whatsapp'] ?? '',
            ],
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Identitas Portal Berita')
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Nama Portal Berita')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('tagline')
                            ->label('Tagline / Slogan')
                            ->maxLength(200),
                        Textarea::make('default_meta_description')
                            ->label('Meta Deskripsi Default (SEO)')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('footer_about')
                            ->label('Deskripsi Singkat di Footer')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Kontak Redaksi')
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact_email')
                            ->label('Email Redaksi')
                            ->email()
                            ->maxLength(150),
                        TextInput::make('phone')
                            ->label('Telepon / WhatsApp')
                            ->maxLength(50),
                        Textarea::make('address')
                            ->label('Alamat Kantor Redaksi')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Media Sosial')
                    ->columns(2)
                    ->schema([
                        TextInput::make('social_links.facebook')->label('Facebook URL')->url(),
                        TextInput::make('social_links.instagram')->label('Instagram URL')->url(),
                        TextInput::make('social_links.youtube')->label('YouTube URL')->url(),
                        TextInput::make('social_links.x')->label('X / Twitter URL')->url(),
                        TextInput::make('social_links.whatsapp')->label('WhatsApp URL')->url(),
                    ]),
            ]);
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $state = $this->form->getState();

        SiteSetting::query()->updateOrCreate(['id' => 1], $state);

        Notification::make()
            ->title('Pengaturan situs berhasil disimpan')
            ->success()
            ->send();
    }
}
