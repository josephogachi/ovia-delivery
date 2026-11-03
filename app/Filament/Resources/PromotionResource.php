<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PromotionResource\Pages;
use App\Models\Promotion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PromotionResource extends Resource
{
    protected static ?string $model = Promotion::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    
    protected static ?string $navigationGroup = 'Menu Management';
    
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Promotion Details')
                    ->description('Set the title and select which specific menu items this discount applies to.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., Weekend Brunch Poolside'),
                            
                        Forms\Components\TextInput::make('discount_percentage')
                            ->label('Discount Percentage (%)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->placeholder('e.g., 15')
                            ->helperText('Leave blank if this is just an informational banner.'),
                            
                        Forms\Components\Select::make('menuItems')
                            ->relationship('menuItems', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->columnSpanFull()
                            ->helperText('Select the specific foods whose prices will automatically drop when this promotion is active.'),
                    ])->columns(2),

                Forms\Components\Section::make('Media & Schedule')
                    ->description('Upload the promotional video or image and set when it should be visible.')
                    ->schema([
                        Forms\Components\FileUpload::make('media_path')
                            ->label('Promotion Banner (Image or Video)')
                            ->directory('promotions')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'video/mp4', 'video/webm'])
                            ->maxSize(20480) // Allows up to 20MB for video uploads
                            ->required()
                            ->columnSpanFull(),
                            
                        Forms\Components\DateTimePicker::make('start_date')
                            ->label('Start Date & Time (Optional)')
                            ->helperText('When should this promotion automatically start?'),
                            
                        Forms\Components\DateTimePicker::make('end_date')
                            ->label('End Date & Time (Optional)')
                            ->after('start_date')
                            ->helperText('When should this promotion automatically expire?'),
                            
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active Status')
                            ->default(true)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                    
                Tables\Columns\TextColumn::make('discount_percentage')
                    ->label('Discount')
                    ->suffix('%')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('menu_items_count')
                    ->counts('menuItems')
                    ->label('Items Included')
                    ->badge(),
                    
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                    
                Tables\Columns\TextColumn::make('start_date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                    
                Tables\Columns\TextColumn::make('end_date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListPromotions::route('/'),
            'create' => Pages\CreatePromotion::route('/create'),
            'edit' => Pages\EditPromotion::route('/{record}/edit'),
        ];
    }
}