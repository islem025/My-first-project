<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrandResource\Pages;
use App\Models\Brand;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Marques';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Gestion des Produits';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nom')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->maxLength(1000),

                Forms\Components\FileUpload::make('image')
                    ->label('Image')
                    ->image()
                    ->directory('brands')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50),
                Tables\Columns\ImageColumn::make('image')
                    ->label('Image')
                    ->getStateUsing(fn ($record) => asset('storage/' . $record->image)),
                // Colonne Date de création ajoutée ici
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date de création')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Supprimer la marque')
                    ->modalDescription('Êtes-vous sûr de vouloir supprimer cette marque ?')
                    ->modalSubmitActionLabel(__('Yes'))
                    ->modalCancelActionLabel(__('No')),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListBrands::route('/'),
            'create' => Pages\CreateBrand::route('/create'),
            'edit' => Pages\EditBrand::route('/{record}/edit'),
        ];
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
