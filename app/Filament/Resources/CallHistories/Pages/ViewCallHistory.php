<?php

namespace App\Filament\Resources\CallHistories\Pages;

use App\Filament\Resources\CallHistories\CallHistoryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCallHistory extends ViewRecord
{
    protected static string $resource = CallHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
