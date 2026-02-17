<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $modelLabel = 'Oldal';

    protected static ?string $pluralModelLabel = 'Oldalak';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    protected static string | \UnitEnum | null $navigationGroup = 'Tartalom';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Oldal neve')
                ->required()
                ->disabled(),
            TextInput::make('slug')
                ->label('Slug')
                ->disabled(),
            TextInput::make('meta_title')
                ->label('SEO cím (meta title)')
                ->maxLength(70)
                ->helperText('Ajánlott hossz: 50-60 karakter'),
            Textarea::make('meta_description')
                ->label('Meta leírás')
                ->maxLength(160)
                ->helperText('Ajánlott hossz: 120-155 karakter')
                ->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Oldal neve')->searchable(),
                TextColumn::make('slug')->label('Slug'),
                TextColumn::make('meta_title')->label('SEO cím')->limit(40),
                TextColumn::make('meta_description')->label('Meta leírás')->limit(50),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
