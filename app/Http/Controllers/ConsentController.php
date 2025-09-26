<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CallHistory;
use App\Models\User;
use App\Notifications\CustomerConsentNotification;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification as LaravelNotification;

class ConsentController extends Controller
{
    public function agree(string $token)
    {
        $customer = Customer::where('consent_token', $token)->firstOrFail();

        // Idempotency: if already agreed, just show success without re-sending notifications
        if ($customer->agreed) {
            return view('consent.success', ['customer' => $customer]);
        }

        $customer->agreed = true;
        // Invalidate token after first use to prevent repeated triggers by email scanners, etc.
        $customer->consent_token = null;
        $customer->save();

        // Ensure we don't create duplicates if the request is retried
        $callHistory = CallHistory::firstOrCreate([
            'customer_id' => $customer->id,
            'notes' => 'Customer agreed via consent link',
        ], [
            'customer_id' => $customer->id,
            'agent_name' => Auth::check() ? (Auth::user()->name ?? 'System') : 'System',
            'notes' => 'Customer agreed via consent link',
            'file_path' => null,
        ]);

        // Notify all agents using Laravel notifications (handles both database and email)
        $agents = User::whereNotNull('id')->get();
        LaravelNotification::send($agents, new CustomerConsentNotification($customer, $callHistory));

        return view('consent.success', ['customer' => $customer]);
    }
}


