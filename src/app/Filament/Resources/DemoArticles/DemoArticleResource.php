<?php

namespace App\Filament\Resources\DemoArticles;

use App\Filament\Resources\DemoArticles\Pages\CreateDemoArticle;
use App\Filament\Resources\DemoArticles\Pages\EditDemoArticle;
use App\Filament\Resources\DemoArticles\Pages\ListDemoArticles;
use App\Models\DemoArticle;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DemoArticleResource extends Resource
{
    protected static ?string $model = DemoArticle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Articles';

    protected static ?string $modelLabel = 'article';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('title')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true),
            TextInput::make('slug')
                ->required()
                ->maxLength(255),
            Select::make('status')
                ->options([
                    'draft' => 'Draft',
                    'published' => 'Published',
                ])
                ->required()
                ->default('draft'),
            Textarea::make('body')
                ->rows(8)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('updated_at')->dateTime()->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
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
            'index' => ListDemoArticles::route('/'),
            'create' => CreateDemoArticle::route('/create'),
            'edit' => EditDemoArticle::route('/{record}/edit'),
        ];
    }
}
