<?php

namespace App\Notifications;

use App\Models\Customer;
use App\Models\CallHistory;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification as BaseNotification;

class CustomerConsentNotification extends BaseNotification
{

    public function __construct(
        public Customer $customer,
        public CallHistory $callHistory
    ) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase($notifiable): array
    {
        return $this->toFilamentNotification($notifiable)->getDatabaseMessage();
    }

    public function toFilamentNotification($notifiable): Notification
    {
        return Notification::make()
            ->title('Customer Consent Received')
            ->body("{$this->customer->first_name} from {$this->customer->business} has agreed to the terms.")
            ->success()
            ->icon('heroicon-o-check-circle')
            ->persistent();
    }

    public function toMail($notifiable): MailMessage
    {
        $callHistoryUrl = route('filament.admin.resources.call-histories.view', $this->callHistory->id);
        $customerUrl = route('filament.admin.resources.customers.view', $this->customer->id);

        return (new MailMessage)
            ->subject('Customer Consent Received - ' . $this->customer->first_name . ' from ' . $this->customer->business)
            ->view('emails.agent-consent-notification', [
                'customer' => $this->customer,
                'callHistory' => $this->callHistory,
                'notifiable' => $notifiable,
                'callHistoryUrl' => $callHistoryUrl,
                'customerUrl' => $customerUrl,
            ]);
    }
}
