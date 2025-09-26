<?php

namespace App\Filament\Resources\CallHistories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class CallHistoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('customer_id')
                    ->relationship('customer', 'first_name')
                    ->required(),
                TextInput::make('agent_name')
                    ->default(fn () => Auth::user()?->name ?? 'System')
                    ->required(),
                Textarea::make('notes')
                    ->columnSpanFull(),
                FileUpload::make('file_path')
                    ->disk('public')
                    ->directory('call-history'),
            ]);
    }
}
