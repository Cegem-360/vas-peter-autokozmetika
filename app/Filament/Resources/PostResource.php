<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $modelLabel = 'Bejegyzés';

    protected static ?string $pluralModelLabel = 'Bejegyzések';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-pencil-square';

    protected static string | \UnitEnum | null $navigationGroup = 'Tartalom';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Cím')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
            TextInput::make('slug')
                ->label('Slug (URL)')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),
            Select::make('category_id')
                ->label('Kategória')
                ->relationship('category', 'name')
                ->preload()
                ->createOptionForm([
                    TextInput::make('name')
                        ->label('Kategória neve')
                        ->required(),
                    TextInput::make('slug')
                        ->label('Slug')
                        ->required(),
                ]),
            FileUpload::make('featured_image')
                ->label('Kiemelt kép')
                ->image()
                ->disk('public')
                ->directory('blog-images')
                ->imageResizeMode('cover')
                ->imageCropAspectRatio('16:9')
                ->imageResizeTargetWidth('1200')
                ->imageResizeTargetHeight('675'),
            Textarea::make('excerpt')
                ->label('Kivonat')
                ->rows(3)
                ->maxLength(500),
            RichEditor::make('content')
                ->label('Tartalom')
                ->fileAttachmentsDisk('public')
                ->fileAttachmentsDirectory('blog-content')
                ->columnSpanFull(),
            Select::make('status')
                ->label('Állapot')
                ->options([
                    'draft' => 'Piszkozat',
                    'published' => 'Publikált',
                ])
                ->default('draft')
                ->required(),
            DateTimePicker::make('published_at')
                ->label('Publikálás dátuma'),
            Select::make('author_id')
                ->label('Szerző')
                ->relationship('author', 'name')
                ->default(fn () => auth()->id())
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')
                    ->label('Kép')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('title')
                    ->label('Cím')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Kategória')
                    ->sortable(),
                TextColumn::make('author.name')
                    ->label('Szerző')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Állapot')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'published' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Piszkozat',
                        'published' => 'Publikált',
                        default => $state,
                    }),
                TextColumn::make('published_at')
                    ->label('Publikálva')
                    ->dateTime('Y.m.d H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Állapot')
                    ->options([
                        'draft' => 'Piszkozat',
                        'published' => 'Publikált',
                    ]),
                SelectFilter::make('category_id')
                    ->label('Kategória')
                    ->relationship('category', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
