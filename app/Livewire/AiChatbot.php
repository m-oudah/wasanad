<?php

namespace App\Livewire;

use App\Services\SanadAiAssistantService;
use Livewire\Component;

class AiChatbot extends Component
{
    public bool $isOpen = false;
    public string $input = '';
    public array $messages = [];

    public function mount(): void
    {
        $isAr = app()->getLocale() === 'ar';
        $this->messages = [
            [
                'role' => 'assistant',
                'text' => $isAr
                    ? 'السلام عليكم! أنا مساعد أهل وسند الذكي. اسألني عن السلال والأسعار، ميزة «لا أعرف عائلة معينة»، الدفع عبر Stripe أو جوال بي، أو التوثيق الأعمى (Blind OTP).'
                    : 'Hello! I am the Wa Sanad AI Assistant. Ask me about baskets & prices, Blind Pool, Stripe / Jawwal Pay, or Blind OTP privacy.',
                'time' => now()->format('H:i'),
            ],
        ];
    }

    public function toggle(): void
    {
        $this->isOpen = !$this->isOpen;
    }

    public function askQuick(string $prompt, SanadAiAssistantService $assistant): void
    {
        $this->input = $prompt;
        $this->sendMessage($assistant);
    }

    public function sendMessage(SanadAiAssistantService $assistant): void
    {
        $text = trim($this->input);
        if ($text === '') {
            return;
        }

        $this->messages[] = [
            'role' => 'user',
            'text' => $text,
            'time' => now()->format('H:i'),
        ];

        $this->input = '';

        $reply = $assistant->reply($text, app()->getLocale(), session('currency', 'ILS'));

        $this->messages[] = [
            'role' => 'assistant',
            'text' => $reply,
            'time' => now()->format('H:i'),
        ];
    }

    public function render()
    {
        return view('livewire.ai-chatbot');
    }
}
