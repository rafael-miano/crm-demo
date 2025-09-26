<?php

namespace App\Filament\Resources\Customers\Pages;

use App\Filament\Resources\Customers\CustomerResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\ConsentMail;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    public function getTitle(): Htmlable|string
    {
        return '';
    }

    protected function afterCreate(): void
    {
        $record = $this->getRecord();

        if (empty($record->consent_token)) {
            $record->consent_token = (string) Str::uuid();
            $record->save();
        }

        Mail::to($record->email)->send(new ConsentMail($record));
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Debug: Let's see what data is being submitted
        \Log::info('Form data before create:', [
            'address_lookup' => $data['address_lookup'] ?? 'NOT_SET',
            'mailing_address' => $data['mailing_address'] ?? 'NOT_SET',
            'mailing_same_as_above' => $data['mailing_same_as_above'] ?? 'NOT_SET',
        ]);
        
        // Remove any validation errors for address_lookup field
        if (isset($data['address_lookup']) && is_string($data['address_lookup'])) {
            // Accept any string value for address_lookup
            return $data;
        }
        
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
