<?php

namespace App\Filament\Resources\CallHistories\Pages;

use App\Filament\Resources\CallHistories\CallHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCallHistories extends ListRecords
{
    protected static string $resource = CallHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
