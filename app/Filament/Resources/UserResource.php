<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Utilisateurs';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Comptes';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nom')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('role')
                    ->label('Rôle')
                    ->options([
                        0 => 'Client',
                        1 => 'Agent',
                        2 => 'SuperAdmin',
                    ])
                    ->required(),
                Forms\Components\Select::make('sexe')
                    ->label('Sexe')
                    ->options([
                        'Homme' => 'Homme',
                        'Femme' => 'Femme',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('password')
                    ->label('Mot de passe')
                    ->password()
                    ->required()
                    ->maxLength(255),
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
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('role')
                    ->label('Rôle')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        '0' => 'Client',
                        '1' => 'Agent',
                        '2' => 'SuperAdmin'
                    })
                    ->sortable()
                    ->searchable(),
                // Ajout de la colonne Date de création
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date de création')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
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
