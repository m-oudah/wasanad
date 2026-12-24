<?php

namespace App\Livewire;

use App\Models\ContactMessage;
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
        $this->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:32',
            'inquiryType' => 'required|in:individual,organization,order_support,partnership,other',
            'orderNumber' => 'nullable|string|max:32',
            'subject' => 'required|string|max:180',
            'message' => 'required|string|min:10|max:2000',
        ]);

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
        $this->reset(['subject', 'message', 'orderNumber']);
    }

    public function render()
    {
        return view('livewire.contact-page');
    }
}
