<?php

namespace App\Filament\Resources\CallHistories\Pages;

use App\Filament\Resources\CallHistories\CallHistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCallHistory extends EditRecord
{
    protected static string $resource = CallHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
