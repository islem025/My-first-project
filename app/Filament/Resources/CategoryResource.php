<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select; // Import de Select
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Catégories';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Gestion des Produits';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label(__('Nom de la catégorie'))
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label(__('Description'))
                    ->required()
                    ->maxLength(500),

                FileUpload::make('image')
                    ->label(__('Image de la catégorie'))
                    ->image()
                    ->disk('public')
                    ->directory('categories')
                    ->visibility('public')
                    ->maxSize(2048) // Limite de taille de l'image à 2 Mo (2048 Ko)
                    ->required(),

                // Champ Select pour la catégorie parente
                Select::make('parent_id')
                    ->label(__('Catégorie Parente'))
                    ->options(function () {
                        return Category::all()->pluck('name', 'id')->toArray();
                    })
                    ->nullable() // Permet de ne pas avoir de catégorie parente
                    ->searchable() // Permet de rechercher une catégorie parente
                    ->placeholder(__('Choisir une catégorie parente')),

                // Champ pour saisir manuellement une catégorie parente
                TextInput::make('new_category_name')
                    ->label(__('Nouvelle Sous-Catégorie'))
                    ->nullable()
                    ->helperText(__('Laissez vide si vous ne voulez pas créer une nouvelle sous-catégorie.')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('Nom de la catégorie'))
                    ->searchable(),

                TextColumn::make('description')
                    ->label(__('Description'))
                    ->limit(50),

                ImageColumn::make('image')
                    ->label(__('Image'))
                    ->disk('public')
                    ->square()
                    ->getStateUsing(fn ($record) => asset('storage/' . $record->image)), // Affiche l'image en forme carrée

                // Afficher le nom de la catégorie parente si elle existe
                TextColumn::make('parent.name')
                    ->label(__('Catégorie Parente'))
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }

    // Méthode pour gérer l'enregistrement de la sous-catégorie
    public static function afterSave(Form $form, $record)
    {
        // Récupérer les informations du formulaire
        $newCategoryName = $form->getState()['new_category_name']; // Nom de la nouvelle sous-catégorie
        $parentCategoryId = $form->getState()['parent_id']; // ID de la catégorie parente sélectionnée

        // Vérifier si une nouvelle sous-catégorie est définie
        if ($newCategoryName) {
            // Si une sous-catégorie doit être créée
            $newSubCategory = Category::create([
                'name' => $newCategoryName,
                'parent_id' => $parentCategoryId, // Associer cette sous-catégorie à la catégorie parente
            ]);
        }

        // S'il y a une catégorie parente sélectionnée, l'associer à la catégorie actuelle
        if ($parentCategoryId) {
            $record->parent_id = $parentCategoryId;
            $record->save();
        }
    }

    
     /**
     * Empêche les utilisateurs non-admins d'accéder à la liste des villes.
     */
    public static function canViewAny(): bool
    {
        return auth()->check() && auth()->user()->role==2;
    }
    /**
     * Empêche les utilisateurs non admins de voir une ville spécifique.
     */
    public static function canView($record): bool
    {
        return auth()->check() && auth()->user()->role==2;
    }

    /**
     * Empêche les utilisateurs non admins de créer de nouvelles villes.
     */
    public static function canCreate(): bool
    {
        return auth()->check() && auth()->user()->role==2;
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
