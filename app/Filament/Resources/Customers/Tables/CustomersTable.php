<?php

namespace App\Filament\Resources\Customers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\CreateAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Essential customer information
                TextColumn::make('first_name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->limit(25),
            
                TextColumn::make('mobile')
                    ->label('Mobile')
                    ->searchable()
                    ->placeholder('No mobile'),
                
                // Location
                TextColumn::make('address_lookup')
                    ->label('Location')
                    ->limit(20)
                    ->searchable(),
                
                // Pricing
                TextColumn::make('level_of_support')
                    ->label('Support Level')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'basic' => 'gray',
                        'standard' => 'warning',
                        'premium' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('price')
                    ->label('Price')
                    ->money()
                    ->sortable()
                    ->placeholder('Not set'),
                
                // Status
                IconColumn::make('agreed')
                    ->label('Consent')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                
                // System fields (hidden by default)
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
