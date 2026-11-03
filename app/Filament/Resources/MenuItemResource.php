<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuItemResource\Pages;
use App\Filament\Resources\MenuItemResource\RelationManagers;
use App\Models\MenuItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MenuItemResource extends Resource
{
    protected static ?string $model = MenuItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

   public static function form(Form $form): Form
{
    return $form
        ->schema([
            \Filament\Forms\Components\Select::make('category_id')
                ->relationship('category', 'name')
                ->required(),
            \Filament\Forms\Components\TextInput::make('name')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (string $operation, $state, \Filament\Forms\Set $set) => $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),
            \Filament\Forms\Components\TextInput::make('slug')
                ->disabled()
                ->dehydrated()
                ->required()
                ->unique(MenuItem::class, 'slug', ignoreRecord: true),
            \Filament\Forms\Components\TextInput::make('price')
                ->required()
                ->numeric()
                ->prefix('KES'),
            \Filament\Forms\Components\Textarea::make('description')
                ->columnSpanFull(),
            \Filament\Forms\Components\FileUpload::make('image')
                ->image()
                ->directory('menu-items')
                ->columnSpanFull(),
            \Filament\Forms\Components\Toggle::make('is_available')
                ->default(true),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            \Filament\Tables\Columns\ImageColumn::make('image'),
            \Filament\Tables\Columns\TextColumn::make('name')
                ->searchable(),
            \Filament\Tables\Columns\TextColumn::make('category.name')
                ->sortable(),
            \Filament\Tables\Columns\TextColumn::make('price')
                ->money('KES')
                ->sortable(),
            \Filament\Tables\Columns\IconColumn::make('is_available')
                ->boolean(),
        ])
        ->filters([
            //
        ])
        ->actions([
            \Filament\Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            \Filament\Tables\Actions\BulkActionGroup::make([
                \Filament\Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMenuItems::route('/'),
            'create' => Pages\CreateMenuItem::route('/create'),
            'edit' => Pages\EditMenuItem::route('/{record}/edit'),
        ];
    }
}
