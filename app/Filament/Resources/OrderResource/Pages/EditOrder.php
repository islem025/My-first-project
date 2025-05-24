<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    
    // Surcharge correcte pour la confirmation sur "Save changes"
    protected function getSaveFormAction(): Action
    {
       return Action::make('save')
    ->label(__('Save changes'))
    ->requiresConfirmation()
    ->modalHeading(__('Confirmation'))
    ->modalDescription(__('Êtes-vous sûr d\'enregistrer l\'état de la commande ?'))
    ->modalSubmitActionLabel(__('Oui, enregistrer'))
    ->modalCancelActionLabel(__('Non, annuler'))

            ->action(fn () => $this->save());
        
    }

}
