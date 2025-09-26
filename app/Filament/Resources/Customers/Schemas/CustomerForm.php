<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Customer')
                    ->columnSpanFull()
                    ->extraAttributes(['class' => 'gap-1 text-xs'])
                    ->columns(2)
                    ->schema([
                        Section::make('Details')
                            ->extraAttributes(['class' => 'gap-1'])
                            ->columns(1)
                            ->schema([
                                Section::make('Identity')
                                    ->extraAttributes(['class' => 'gap-1 text-xs'])
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('first_name'),
                                        TextInput::make('email')
                                            ->label('Email address')
                                            ->email()
                                            ->required(),
                                    ]),
                                TextInput::make('business'),
                                Select::make('address_lookup')
                                    ->label('Select AU Address')
                                    ->searchable()
                                    ->allowHtml()
                                    ->validationAttribute('Select AU Address')
                                    ->rules(['nullable', 'string'])
                                    ->options(function () {
                                        // Return popular addresses as default options
                                        return [
                                            'George Street, Sydney, NSW 2000' => 'George Street, Sydney, NSW 2000',
                                            'Collins Street, Melbourne, VIC 3000' => 'Collins Street, Melbourne, VIC 3000',
                                            'Queen Street, Brisbane, QLD 4000' => 'Queen Street, Brisbane, QLD 4000',
                                            'Hay Street, Perth, WA 6000' => 'Hay Street, Perth, WA 6000',
                                            'King William Street, Adelaide, SA 5000' => 'King William Street, Adelaide, SA 5000',
                                        ];
                                    })
                                    ->getSearchResultsUsing(function (string $search): array {
                                        if (strlen($search) < 3) {
                                            return [];
                                        }

                                        try {
                                            $response = \Http::get(route('au-addresses.search'), [
                                                'q' => $search,
                                                'limit' => 10
                                            ]);

                                            if ($response->successful()) {
                                                $addresses = $response->json();
                                                return collect($addresses)->mapWithKeys(function ($address) {
                                                    return [$address['full_address'] => $address['full_address']];
                                                })->toArray();
                                            }
                                        } catch (\Exception $e) {
                                            \Log::error('Address search error: ' . $e->getMessage());
                                        }

                                        return [];
                                    })
                                    ->getOptionLabelUsing(function ($value): ?string {
                                        return $value; // The value is already the full address
                                    })
                                    ->live()
                                    ->dehydrated()
                                    ->afterStateUpdated(function ($state, $set, Get $get) {
                                        if (!$state)
                                            return;

                                        // Check if it's a popular address
                                        $popularAddresses = [
                                            'George Street, Sydney, NSW 2000' => ['George Street', 'Sydney', 'NSW', '2000'],
                                            'Collins Street, Melbourne, VIC 3000' => ['Collins Street', 'Melbourne', 'VIC', '3000'],
                                            'Queen Street, Brisbane, QLD 4000' => ['Queen Street', 'Brisbane', 'QLD', '4000'],
                                            'Hay Street, Perth, WA 6000' => ['Hay Street', 'Perth', 'WA', '6000'],
                                            'King William Street, Adelaide, SA 5000' => ['King William Street', 'Adelaide', 'SA', '5000'],
                                        ];

                                        if (isset($popularAddresses[$state])) {
                                            $address = $popularAddresses[$state];
                                            $set('address_no', $address[0]);
                                            $set('address_suburb', $address[1]);
                                            $set('address_state', $address[2]);
                                            $set('address_postcode', $address[3]);

                                            if ($get('mailing_same_as_above')) {
                                                $set('mailing_address', $state);
                                            }
                                            return;
                                        }

                                        // For API addresses, search for details
                                        try {
                                            $searchTerm = explode(',', $state)[0] ?? $state;

                                            $response = \Http::get(route('au-addresses.search'), [
                                                'q' => $searchTerm,
                                                'limit' => 1
                                            ]);

                                            if ($response->successful()) {
                                                $addresses = $response->json();
                                                if (!empty($addresses)) {
                                                    $address = $addresses[0];
                                                    $set('address_no', $address['street']);
                                                    $set('address_suburb', $address['suburb']);
                                                    $set('address_state', $address['state']);
                                                    $set('address_postcode', $address['postcode']);

                                                    if ($get('mailing_same_as_above')) {
                                                        $set('mailing_address', $address['full_address']);
                                                    }
                                                }
                                            }
                                        } catch (\Exception $e) {
                                            \Log::error('Address lookup error: ' . $e->getMessage());
                                        }
                                    }),

                                Checkbox::make('mailing_same_as_above')
                                    ->label('Mailing same as above')
                                    ->inline()
                                    ->default(false)
                                    ->afterStateUpdated(function (Get $get, Set $set, $checked) {
                                        if (!$checked) {
                                            // Clear mailing address when unchecked
                                            $set('mailing_address', '');
                                            return;
                                        }

                                        // When checked, populate mailing address from selected AU address
                                        $selected = (string) $get('address_lookup');
                                        if (!$selected) {
                                            return;
                                        }

                                        // Since we're now storing the full address as the value,
                                        // we can just use it directly for the mailing address
                                        $set('mailing_address', $selected);
                                    })
                                    ->live()
                                    ->dehydrated(), // Ensure this field is saved to database
                                Textarea::make('mailing_address')
                                    ->autosize(false)
                                    ->rows(2)
                                    ->disabled(fn(Get $get) => (bool) $get('mailing_same_as_above'))
                                    ->placeholder(
                                        fn(Get $get) =>
                                        $get('mailing_same_as_above') && $get('address_lookup') ?
                                        'Will be filled automatically from selected address' :
                                        'Enter mailing address'
                                    )
                                    ->dehydrated() // Ensure the field is always saved
                                    ->afterStateHydrated(function (Textarea $component, $state, Get $get) {
                                        // When loading existing data, if mailing_same_as_above is checked but mailing_address is empty,
                                        // populate it from the selected address
                                        if ($get('mailing_same_as_above') && empty($state) && $get('address_lookup')) {
                                            $a = config('au_addresses.' . $get('address_lookup'));
                                            if ($a) {
                                                $line = $a[0] . ', ' . $a[1] . ', ' . $a[2] . ' ' . $a[3];
                                                $component->state($line);
                                            }
                                        }
                                    }),
                                RichEditor::make('personal_note')
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsDirectory('customer-notes')
                                    ->fileAttachmentsVisibility('public')
                                    ->fileAttachmentsMaxSize(8192)
                                    ->maxLength(5000)
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'underline',
                                        'strike',
                                        'bulletList',
                                        'orderedList',
                                        'link',
                                        'blockquote',
                                        'codeBlock',
                                        'h2',
                                        'h3',
                                        'attachFiles',
                                        'undo',
                                        'redo',
                                    ]),
                            ]),

                        Section::make('Contact & Pricing')
                            ->columns(1)
                            ->extraAttributes(['class' => 'gap-1 text-xs'])
                            ->schema([
                                Section::make('Pricing')
                                    ->extraAttributes(['class' => 'gap-1 text-xs'])
                                    ->columns(3)
                                    ->schema([
                                        Select::make('level_of_support')
                                            ->options([
                                                'basic' => 'Basic',
                                                'standard' => 'Standard',
                                                'premium' => 'Premium',
                                            ]),
                                        TextInput::make('price')
                                            ->numeric()
                                            ->prefix('$'),
                                        TextInput::make('custom_price')
                                            ->numeric()
                                            ->prefix('$'),
                                    ]),
                                Section::make('Authority')
                                    ->extraAttributes(['class' => 'gap-1 text-xs'])
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('authority_first_name')
                                            ->label('Authority First Name'),
                                        TextInput::make('authority_last_name')
                                            ->label('Authority Last Name'),
                                    ]),
                                Section::make('Phones')
                                    ->extraAttributes(['class' => 'gap-1 text-xs'])
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('landline') // Include the word "phone"
                                            ->label('Landline')
                                            ->tel()
                                            ->placeholder('02 5555 1234')
                                            ->extraAttributes([
                                                'inputmode' => 'numeric',
                                                'pattern' => '^02\s\d{4}\s\d{4}$',
                                            ])
                                            ->rules(['regex:/^02\s\d{4}\s\d{4}$/'])
                                            ->maxLength(13),
                                        TextInput::make('mobile')
                                            ->label('Mobile Phone'),
                                    ]),
                                TextInput::make('website')
                                    ->url(),
                            ]),
                    ]),
            ]);
    }
}
