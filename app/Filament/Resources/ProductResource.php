<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\BulkActionGroup;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Produits';

    protected static ?string $navigationGroup = 'Gestion des Produits';
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('') // Section principale (gauche)
                    ->schema([

                        
                        // Informations générales
                        Section::make('Informations générales')
                            ->schema([
                                TextInput::make('name')->label('Nom du produit')->required(),
                                TextInput::make('sku')->label('Sku du produit')->required(),
                                Textarea::make('description')->label('Description')->required(),
                                Section::make('Informations générales')
    ->schema([
        TextInput::make('name')->label('Nom du produit')->required(),
        TextInput::make('sku')->label('Sku du produit')->required(),
        Textarea::make('description')->label('Description')->required(),
        Select::make('active')->label('Etat')->options([
            true => 'Actif',
            false => 'Désactivé',
        ]),
        
        Select::make('category_id')->label('Catégorie')->relationship('category','name')->searchable()->preload(),
        Select::make('brand_id')->label('Marque')->relationship('Brand','name')->searchable()->preload(),
    ])
    ->columns(1)
    ->columnSpan(1),

                                Select::make('category_id')->label('Catégorie')->relationship('category','name')->searchable()->preload(),
                                Select::make('brand_id')->label('Marque')->relationship('Brand','name')->searchable()->preload(),
                            ])
                            ->columns(1)
                            ->columnSpan(1),
                        
                        // Tarification
                        Section::make('Tarification')
                            ->schema([
                                TextInput::make('price')->label('Prix')->required(),
                                TextInput::make('discount')->label('Réduction')->numeric()->nullable(),
                            ])
                            ->columns(1)
                            ->columnSpan(1),
                    ])
                    ->columns(1)
                    ->columnSpan(2),
                
                // Galerie d’images (droite)
                Section::make('Galerie d’images')
                    ->schema([
                        FileUpload::make('image')
                        ->label('Image Principale')
                        ->image()
                        ->disk('public')
                        ->directory('products/images'),

                        Repeater::make('medias')
                            ->schema([
                                FileUpload::make('image')
                                    ->label('')
                                    ->image()
                                    ->disk('public')
                                    ->directory('products/images'),
                            ])
                            ->itemLabel('Image')
                            ->columns(1)
                            ->columnSpan(1)
                            ->createItemButtonLabel('Ajouter une image'), // Updated to use createItemButton
                    ])
                    ->columns(1)
                    ->columnSpan(1),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nom'),
                TextColumn::make('category_id')->label('ID Catégorie'),
                TextColumn::make('brand_id')->label('ID Marque'),
                TextColumn::make('active')
                ->label('Statut')
                ->formatStateUsing(fn ($state) => $state ? 'Actif' : 'Désactivé'),
            
                TextColumn::make('price')->label('Prix')->sortable(),
                ImageColumn::make('image')->label('Image principale')->getStateUsing(fn ($record) => asset('storage/' . $record->image)),
            ])
            ->filters([])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    
     /**
     * Empêche les utilisateurs non-admins d'accéder à la liste des villes.
     */
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->role==1 || auth()->user()->role==2);
    }
    /**
     * Empêche les utilisateurs non admins de voir une ville spécifique.
     */
    public static function canView($record): bool
    {
        return auth()->check() && (auth()->user()->role==1 || auth()->user()->role==2);
    }

    /**
     * Empêche les utilisateurs non admins de créer de nouvelles villes.
     */
    public static function canCreate(): bool
    {
        return auth()->check() && (auth()->user()->role==1 || auth()->user()->role==2);
    }

    /**
     * Empêche les utilisateurs non admins de modifier une ville existante.
     */
    public static function canEdit($record): bool
    {
        return auth()->check() && auth()->user()->role==2;
    }

    /**
     * Empêche les utilisateurs non admins de supprimer une ville.
     */
    public static function canDelete($record): bool
    {
        return auth()->check() && auth()->user()->role==2;
    }
    public static function canDeleteAny(): bool
    {
        return auth()->check() && auth()->user()->role == 2;
    }
}
