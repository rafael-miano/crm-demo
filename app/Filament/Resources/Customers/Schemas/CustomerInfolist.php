<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Support\Enums\FontWeight;
use Filament\Schemas\Schema;

class CustomerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Customer Information Row (3 columns)
                TextEntry::make('first_name')
                    ->label('Name')
                    ->weight(FontWeight::Bold)
                    ->placeholder('-')
                    ->columnSpan(1),
                TextEntry::make('email')
                    ->label('Email')
                    ->weight(FontWeight::Bold)
                    ->placeholder('-')
                    ->columnSpan(1),
                TextEntry::make('business')
                    ->label('Business')
                    ->weight(FontWeight::Bold)
                    ->placeholder('-')
                    ->columnSpan(1),

                // Contact Information Row (3 columns)
                TextEntry::make('landline')
                    ->label('Landline')
                    ->weight(FontWeight::Bold)
                    ->placeholder('-')
                    ->columnSpan(1),
                TextEntry::make('mobile')
                    ->label('Mobile')
                    ->weight(FontWeight::Bold)
                    ->placeholder('-')
                    ->columnSpan(1),
                TextEntry::make('website')
                    ->label('Website')
                    ->weight(FontWeight::Bold)
                    ->placeholder('-')
                    ->columnSpan(1),

                // Address Information Row (2 columns)
                TextEntry::make('address_lookup')
                    ->label('Selected Address')
                    ->weight(FontWeight::Bold)
                    ->formatStateUsing(function ($record) {
                        if (!$record->address_lookup) {
                            return '-';
                        }
                        
                        // Handle preloaded popular addresses (legacy format)
                        if (str_starts_with($record->address_lookup, 'popular_')) {
                            $popularAddresses = [
                                'popular_sydney' => '123 George Street, Sydney, NSW 2000',
                                'popular_melbourne' => '456 Collins Street, Melbourne, VIC 3000',
                                'popular_brisbane' => '789 Queen Street, Brisbane, QLD 4000',
                                'popular_perth' => '321 Hay Street, Perth, WA 6000',
                                'popular_adelaide' => '654 King William Street, Adelaide, SA 5000',
                            ];
                            
                            return $popularAddresses[$record->address_lookup] ?? '-';
                        }
                        
                        // Now we store the full address directly, so just return it
                        return $record->address_lookup;
                    })
                    ->placeholder('-')
                    ->columnSpan(1),
                TextEntry::make('mailing_address')
                    ->label('Mailing Address')
                    ->weight(FontWeight::Bold)
                    ->placeholder('-')
                    ->columnSpan(1),

                // Authority Information (Full Width)
                TextEntry::make('authority_full_name')
                    ->label('Authority Name')
                    ->weight(FontWeight::Bold)
                    ->placeholder('-')
                    ->columnSpanFull(),

                // Pricing Information Row (3 columns)
                TextEntry::make('level_of_support')
                    ->label('Level of Support')
                    ->weight(FontWeight::Bold)
                    ->placeholder('-')
                    ->columnSpan(1),
                TextEntry::make('price')
                    ->label('Price')
                    ->weight(FontWeight::Bold)
                    ->money()
                    ->placeholder('-')
                    ->columnSpan(1),
                TextEntry::make('custom_price')
                    ->label('Custom Price')
                    ->weight(FontWeight::Bold)
                    ->money()
                    ->placeholder('-')
                    ->columnSpan(1),

                // Personal Note (Full Width)
                TextEntry::make('personal_note')
                    ->label('Personal Note')
                    ->weight(FontWeight::Bold)
                    ->placeholder('-')
                    ->columnSpanFull()
                    ->html(),

                // System Information Row (2 columns)
                TextEntry::make('created_at')
                    ->label('Created')
                    ->weight(FontWeight::Bold)
                    ->dateTime(format: 'F j, Y, g:i A')
                    ->placeholder('-')
                    ->columnSpan(1),
                TextEntry::make('updated_at')
                    ->label('Last Updated')
                    ->weight(FontWeight::Bold)
                    ->dateTime(format: 'F j, Y, g:i A')
                    ->placeholder('-')
                    ->columnSpan(1),
            ]);
    }
}
