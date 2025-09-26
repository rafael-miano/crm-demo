<?php

namespace App\Filament\Resources\Customers;

use App\Filament\Resources\Customers\Pages\CreateCustomer;
use App\Filament\Resources\Customers\Pages\EditCustomer;
use App\Filament\Resources\Customers\Pages\ListCustomers;
use App\Filament\Resources\Customers\Pages\ViewCustomer;
use App\Filament\Resources\Customers\Schemas\CustomerForm;
use App\Filament\Resources\Customers\Schemas\CustomerInfolist;
use App\Filament\Resources\Customers\Tables\CustomersTable;
use App\Models\Customer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\ConsentMail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';
    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'first_name';

    public static function form(Schema $schema): Schema
    {
        return CustomerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CustomerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomersTable::configure($table);
    }

    public static function beforeCreate(array $data): array
    {
        // Debug: Let's see what data we're about to save
        \Log::info('CustomerResource beforeCreate data:', [
            'address_lookup' => $data['address_lookup'] ?? 'NOT_SET',
            'mailing_address' => $data['mailing_address'] ?? 'NOT_SET',
            'mailing_same_as_above' => $data['mailing_same_as_above'] ?? 'NOT_SET',
        ]);

        // If mailing_same_as_above is checked, populate mailing_address from selected address
        if (!empty($data['mailing_same_as_above']) && !empty($data['address_lookup'])) {
            $data['mailing_address'] = self::getMailingAddress($data['address_lookup']);
        }

        return $data;
    }

    public static function beforeSave(array $data): array
    {
        // If mailing_same_as_above is checked, populate mailing_address from selected address
        if (!empty($data['mailing_same_as_above']) && !empty($data['address_lookup'])) {
            $data['mailing_address'] = self::getMailingAddress($data['address_lookup']);
        }

        return $data;
    }

    public static function afterSave(Customer $record): void
    {
        // If mailing_same_as_above is checked but mailing_address is empty, populate it
        if ($record->mailing_same_as_above && empty($record->mailing_address) && $record->address_lookup) {
            $record->mailing_address = self::getMailingAddress($record->address_lookup);
            $record->save();
        }
    }

    private static function getMailingAddress(string $addressLookup): ?string
    {
        // Handle preloaded popular addresses
        if (str_starts_with($addressLookup, 'popular_')) {
            $popularAddresses = [
                'popular_sydney' => '123 George Street, Sydney, NSW 2000',
                'popular_melbourne' => '456 Collins Street, Melbourne, VIC 3000',
                'popular_brisbane' => '789 Queen Street, Brisbane, QLD 4000',
                'popular_perth' => '321 Hay Street, Perth, WA 6000',
                'popular_adelaide' => '654 King William Street, Adelaide, SA 5000',
            ];

            return $popularAddresses[$addressLookup] ?? null;
        }

        // Handle API-based addresses
        try {
            $response = \Http::get(route('au-addresses.get'), [
                'place_id' => $addressLookup
            ]);

            if ($response->successful()) {
                $address = $response->json();
                return $address['full_address'] ?? null;
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching address: ' . $e->getMessage());
        }

        return null;
    }

    public static function afterCreate(Customer $record): void
    {
        // Debug: Let's see what was actually saved
        \Log::info('CustomerResource afterCreate - saved record:', [
            'id' => $record->id,
            'address_lookup' => $record->address_lookup,
            'mailing_address' => $record->mailing_address,
            'mailing_same_as_above' => $record->mailing_same_as_above,
        ]);

        $record->consent_token = (string) Str::uuid();
        $record->save();

        Mail::to($record->email)->send(new ConsentMail($record));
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
            'index' => ListCustomers::route('/'),
            'create' => CreateCustomer::route('/create'),
            'view' => ViewCustomer::route('/{record}'),
            'edit' => EditCustomer::route('/{record}/edit'),
        ];
    }
}
