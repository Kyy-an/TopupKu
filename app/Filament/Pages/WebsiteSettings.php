<?php

namespace App\Filament\Pages;

use App\Models\WebsiteSetting;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;

class WebsiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan Website';
    protected static ?int $navigationSort = 3;
    protected static ?string $slug = 'settings';
    protected string $view = 'filament.pages.website-settings';
    public ?array $data = [];

    public function getHeading(): string
    {
        return 'Pengaturan Website';
    }

    public function getSubheading(): ?string
    {
        return 'Kelola informasi toko dan pengaturan branding Anda.';
    }

    public function mount(): void
{
    $settings = [
        'site_name',
        'site_title',
        'site_logo',
        'site_description',
        'site_favicon',
        'site_instragam',
        'site_tiktok',
        'site_youtube',
        'site_facebook',
        'site_twitter',
        'site_discord',
        'site_email',
        'site_whatsapp',
        'seo_description',
        'seo_image',
    ];

    $values = [];

    foreach ($settings as $key) {
        $values[$key] = WebsiteSetting::getValue($key, '');
    }

    $this->form->fill($values);
}

    
public function form(Schema $schema): Schema
{
    return $schema
        ->components([

            Section::make('Informasi Dasar')
                ->description('Konfigurasi detail dasar toko dan informasi kontak Anda.')
                ->columns(2)
                ->schema([
                    TextInput::make('site_name')
                        ->label('Nama Website')
                        ->maxLength(255)
                        ->helperText('Nama ini akan ditampilkan di etalase dan faktur Anda.'),
                    TextInput::make('site_email')
                        ->label('Alamat Email')
                        ->helperText('Alamat Email perusahaan.')
                        ->email(),
                ]),

            Section::make('Branding & SEO')
                ->description('Kustomisasi tampilan visual toko dan optimisasi mesin pencari.')
                ->columns(2)
                ->schema([
                    FileUpload::make('site_logo')
                        ->label('Logo Website')
                        ->image()
                        ->disk('public')
                        ->directory('website/logo')
                        ->visibility('public')
                        ->helperText('Unggah Logo Website Anda')
                        ->imageEditor()
                        ->maxSize(2048),
                    TextInput::make('site_title')
                        ->label('Judul Situs')
                        ->helperText('Judul yang ditampilkan di tab browser dan hasil pencarian. Kosongkan untuk menggunakan nama toko.')
                        ->maxLength(255),
                    Textarea::make('seo_description')
                        ->label('Deskripsi Meta')
                        ->helperText('Deskripsi toko yang akan muncul di hasil pencarian Google. Maksimal 500 karakter.')
                        ->maxLength(500)
                        ->rows(3),
                    FileUpload::make('site_favicon')
                        ->label('Ikon Browser')
                        ->helperText('Ikon yang ditampilkan di tab browser, bookmark, hasil pencarian google, dan chrome apps. Otomatis akan dikonversikan menjadi 512x512. Maksimal 1MB.')
                        ->disk('public')
                        ->directory('website')
                        ->visibility('public')
                        ->image()
                        ->maxSize(1024),
                    FileUpload::make('seo_image')
                        ->label('Gambar Sosial Media')
                        ->helperText('Gambar yang ditampilkan saat toko dibagikan di media sosial (Facebook, Twitter, dll). Ukuran optimal 1200x630px.')
                        ->disk('public')
                        ->directory('website/seo')
                        ->visibility('public')
                        ->imageEditor()
                        ->image()
                        ->maxSize(2048),
                ]),

            Section::make('Media Sosial')
                ->description('Tambahkan akun media sosial toko untuk meningkatkan keterpercayaan pelanggan.')
                ->columns(2)
                ->schema([
                    TextInput::make('site_instragam')
                        ->label('Username Instagram')
                        ->helperText('Username Instragam tanpa simbol @')
                        ->url(),
                    TextInput::make('site_tiktok')
                        ->label('Username TikTok')
                        ->helperText('Username Tiktok tanpa simbol @')
                        ->url(),
                    TextInput::make('site_whatsapp')
                        ->label('Nomor WhatsApp')
                        ->helperText('Nomor WhatsApp dengan kode negara (contoh: 628123456789)')
                        ->tel(),
                    TextInput::make('site_youtube')
                        ->label('Username YouTube')
                        ->helperText('Username Youtube tanpa simbol @')
                        ->url(),
                    TextInput::make('site_facebook')
                        ->label('Username Facebook')
                        ->helperText('Username Facebook tanpa simbol @')
                        ->url(),
                    TextInput::make('site_twitter')
                        ->label('Username Twitter / X')
                        ->helperText('Username Twitter / X tanpa simbol @')
                        ->url(),
                    TextInput::make('site_discord')
                        ->label('Link Discord')
                        ->helperText('Link Komunitas discord')
                        ->url(),
                ]),

            Section::make('Footer')
                ->description('Kustomisasi teks deskripsi yang ditampilkan di footer toko.')
                ->schema([
                    Textarea::make('site_description')
                        ->label('Deskripsi Footer')
                        ->helperText('Teks deskripsi yang akan ditampilkan di bagian footer toko. Kosongkan untuk menggunakan teks default.')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ])
        ->statePath('data');
}


    public function save(): void
    {
        $validated = $this->form->getState();

        foreach ($validated as $key => $value) {
            WebsiteSetting::setValue($key, $value ?? '');
        }

        Notification::make()
            ->title('Pengaturan berhasil disimpan')
            ->success()
            ->send();
    }

}
