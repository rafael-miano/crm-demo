<?php

namespace App\Filament\Resources\CallHistories;

use App\Filament\Resources\CallHistories\Pages\CreateCallHistory;
use App\Filament\Resources\CallHistories\Pages\EditCallHistory;
use App\Filament\Resources\CallHistories\Pages\ListCallHistories;
use App\Filament\Resources\CallHistories\Pages\ViewCallHistory;
use App\Filament\Resources\CallHistories\Schemas\CallHistoryForm;
use App\Filament\Resources\CallHistories\Schemas\CallHistoryInfolist;
use App\Filament\Resources\CallHistories\Tables\CallHistoriesTable;
use App\Models\CallHistory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CallHistoryResource extends Resource
{
    protected static ?string $model = CallHistory::class;

    protected static string|BackedEnum|null $navigationIcon = 'ionicon-call';

    protected static ?string $recordTitleAttribute = 'customer_id';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return CallHistoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CallHistoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CallHistoriesTable::configure($table);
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
            'index' => ListCallHistories::route('/'),
            'create' => CreateCallHistory::route('/create'),
            'view' => ViewCallHistory::route('/{record}'),
            'edit' => EditCallHistory::route('/{record}/edit'),
        ];
    }
}
