<?php

namespace App\Filament\Resources\Customers\Pages;

use App\Filament\Resources\Customers\CustomerResource;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use App\Models\Customer;

class ListCustomers extends ListRecords
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('exportCsv')
                ->label('Export CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(function () {
                    $filename = 'customers-' . now()->format('Ymd-His') . '.csv';
                    $columns = [
                        'email', 'first_name', 'business',
                        'address_no', 'address_suburb', 'address_state', 'address_postcode',
                        'mailing_address', 'level_of_support', 'price', 'custom_price',
                        'authority_first_name', 'authority_last_name', 'landline', 'mobile', 'website',
                        'created_at',
                    ];

                    return response()->streamDownload(function () use ($columns) {
                        $out = fopen('php://output', 'w');
                        fputcsv($out, $columns);
                        Customer::select($columns)->orderBy('id')->chunk(500, function ($rows) use ($out) {
                            foreach ($rows as $row) {
                                fputcsv($out, $row->only(array_keys($row->getAttributes())));
                            }
                        });
                        fclose($out);
                    }, $filename, [
                        'Content-Type' => 'text/csv',
                    ]);
                }),
        ];
    }
}
