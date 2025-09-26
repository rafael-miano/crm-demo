<?php

namespace App\Mail;

use App\Models\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class ConsentMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Customer $customer)
    {
    }
    public function build()
    {
        // Build consent link using ngrok base URL
        $ngrokBaseUrl = rtrim(env('NGROK_URL', '  https://928c73883e64.ngrok-free.app'), '/');
        $relativeConsentPath = route('consent.agree', ['token' => $this->customer->consent_token], false);
        // Append query to bypass ngrok browser warning page
        $separator = str_contains($relativeConsentPath, '?') ? '&' : '?';
        $url = $ngrokBaseUrl . $relativeConsentPath . $separator . 'ngrok-skip-browser-warning=1';

        $noteHtml = $this->customer->personal_note ?? '';
        if ($noteHtml !== '') {
            $appUrl = $ngrokBaseUrl;
            $noteHtml = Str::of($noteHtml)
                ->replace('src="/storage/', 'src="' . $appUrl . '/storage/')
                ->replace("src='/storage/", "src='" . $appUrl . "/storage/")
                ->toString();
        }

        return $this->subject('Please Confirm Your Agreement')
            ->view('emails.consent', [
                'url' => $url,
                'customer' => $this->customer,
                'noteHtml' => $noteHtml,
            ]);
    }
}