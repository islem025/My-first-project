<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\Filament\Resources\CategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    // Cette méthode ajoute un bouton "Créer" dans l'en-tête de la page
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),  // Permet de créer une nouvelle catégorie
        ];
    }

    // Si vous souhaitez personnaliser le titre, vous pouvez le faire sans redéfinir getTitle()
    // Filament gère par défaut le titre en fonction de la ressource.
}
