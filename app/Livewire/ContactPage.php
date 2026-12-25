<?php

namespace App\Livewire;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\Http;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ContactPage extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $inquiryType = 'individual';
    public string $orderNumber = '';
    public string $subject = '';
    public string $message = '';
    public string $recaptchaToken = '';

    public ?string $submittedTicket = null;

    public function mount(): void
    {
        if (auth()->check()) {
            $this->name = auth()->user()->name;
            $this->email = auth()->user()->email;
            $this->phone = (string) (auth()->user()->phone ?? '');
        }
    }

    public function submit(): void
    {
        $rules = [
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:32',
            'inquiryType' => 'required|in:individual,organization,order_support,partnership,other',
            'orderNumber' => 'nullable|string|max:32',
            'subject' => 'required|string|max:180',
            'message' => 'required|string|min:10|max:2000',
        ];

        if (!app()->runningUnitTests()) {
            $rules['recaptchaToken'] = 'required|string';
        }

        $this->validate($rules, [
            'recaptchaToken.required' => app()->getLocale() === 'ar'
                ? 'يرجى إتمام التحقق الأمني (أنا لست برنامج روبوت) قبل الإرسال.'
                : 'Please complete the Google reCAPTCHA verification before sending.',
        ]);

        if (!app()->runningUnitTests()) {
            $verified = false;
            try {
                $response = Http::asForm()->timeout(8)->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $this->recaptchaToken,
                    'remoteip' => request()->ip(),
                ]);
                $verified = (bool) data_get($response->json(), 'success', false);
            } catch (\Throwable $e) {
                $verified = false;
            }

            if (!$verified) {
                $this->recaptchaToken = '';
                $this->dispatch('reset-recaptcha');
                $this->addError('recaptchaToken', app()->getLocale() === 'ar'
                    ? 'فشل التحقق من Google reCAPTCHA، يرجى المحاولة مرة أخرى.'
                    : 'Google reCAPTCHA verification failed. Please try again.');
                return;
            }
        }

        $ticket = ContactMessage::create([
            'ticket_number' => ContactMessage::generateTicketNumber(),
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'inquiry_type' => $this->inquiryType,
            'order_number' => $this->orderNumber ?: null,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => 'new',
        ]);

        $this->submittedTicket = $ticket->ticket_number;
        $this->reset(['subject', 'message', 'orderNumber', 'recaptchaToken']);
        $this->dispatch('reset-recaptcha');
    }

    public function render()
    {
        return view('livewire.contact-page', [
            'recaptchaSiteKey' => config('services.recaptcha.site_key'),
        ]);
    }
}
