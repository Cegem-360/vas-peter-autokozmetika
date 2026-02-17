<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Beállítások';

    protected static ?string $title = 'Weboldal beállítások';

    protected static string | \UnitEnum | null $navigationGroup = 'Adminisztráció';

    protected static ?int $navigationSort = 20;

    protected string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::instance();
        $this->form->fill($settings->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                TextInput::make('ga_tracking_id')
                    ->label('Google Analytics mérési azonosító')
                    ->placeholder('G-XXXXXXXXXX')
                    ->helperText('GA4 Measurement ID (pl.: G-XXXXXXXXXX)'),
                TextInput::make('google_search_console_meta')
                    ->label('Google Search Console meta tag')
                    ->placeholder('xxxxxxxxxxxxxxxx')
                    ->helperText('A google-site-verification meta tag content értéke'),
                TextInput::make('facebook_pixel_id')
                    ->label('Facebook Pixel ID')
                    ->placeholder('123456789012345'),
                Textarea::make('custom_head_scripts')
                    ->label('Egyéni szkriptek a <head>-ben')
                    ->rows(5)
                    ->helperText('HTML/JS kód, ami a záró </head> tag elé kerül'),
                Textarea::make('custom_body_scripts')
                    ->label('Egyéni szkriptek a <body>-ban')
                    ->rows(5)
                    ->helperText('HTML/JS kód, ami a nyitó <body> tag után kerül'),
            ]);
    }

    public function save(): void
    {
        $settings = Setting::instance();
        $settings->update($this->form->getState());

        cache()->forget('site_settings');

        Notification::make()
            ->title('Beállítások mentve')
            ->success()
            ->send();
    }
}
