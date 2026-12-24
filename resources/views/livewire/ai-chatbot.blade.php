<div class="fixed bottom-5 end-5 z-50">
    @php $isAr = app()->getLocale() === 'ar'; @endphp

    @if($isOpen)
        <!-- AI Chatbot Panel -->
        <div class="mb-3 w-[340px] sm:w-[390px] bg-white rounded-3xl border border-sanad-border shadow-2xl shadow-sanad-primary/20 overflow-hidden flex flex-col max-h-[540px]">
            <!-- Header -->
            <div class="bg-gradient-to-r from-sanad-primaryDark to-sanad-primary text-white px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-lg font-black">
                        ✦
                    </div>
                    <div>
                        <div class="text-sm font-black leading-tight">
                            {{ $isAr ? 'مساعد أهل وسند الذكي' : 'Wa Sanad AI Assistant' }}
                        </div>
                        <div class="text-[11px] text-white/85 flex items-center gap-1.5 mt-0.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                            {{ $isAr ? 'متصل الآن • ذكاء اصطناعي' : 'Online • AI Support' }}
                        </div>
                    </div>
                </div>
                <button type="button" wire:click="toggle" aria-label="Close"
                        class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center text-sm font-black transition">
                    ✕
                </button>
            </div>

            <!-- Messages List -->
            <div class="p-4 space-y-3 overflow-y-auto flex-1 bg-sanad-surface/70 max-h-[310px]">
                @foreach($messages as $msg)
                    <div class="flex {{ $msg['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%] rounded-2xl px-3.5 py-2.5 text-xs leading-relaxed shadow-sm whitespace-pre-line
                            {{ $msg['role'] === 'user'
                                ? 'bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white font-semibold rounded-be-sm'
                                : 'bg-white border border-sanad-border text-sanad-slate font-medium rounded-bs-sm' }}">
                            {{ $msg['text'] }}
                            <div class="text-[10px] mt-1 opacity-65 ltr-num {{ $msg['role'] === 'user' ? 'text-white' : 'text-slate-400' }}">
                                {{ $msg['time'] }}
                            </div>
                        </div>
                    </div>
                @endforeach

                <div wire:loading wire:target="sendMessage,askQuick" class="flex justify-start">
                    <div class="bg-white border border-sanad-border rounded-2xl px-4 py-2 text-xs text-sanad-primary font-bold animate-pulse">
                        {{ $isAr ? 'جاري التفكير...' : 'Thinking...' }}
                    </div>
                </div>
            </div>

            <!-- Quick Suggestion Chips -->
            <div class="px-3.5 py-2 bg-white border-t border-sanad-border/70 flex flex-wrap gap-1.5">
                @php
                    $chips = $isAr
                        ? ['ما هي السلال المتوفرة؟', 'ميزة لا أعرف عائلة معينة', 'طرق الدفع', 'كيف يعمل Blind OTP؟']
                        : ['Available baskets?', 'Blind Pool feature', 'Payment methods', 'How does Blind OTP work?'];
                @endphp
                @foreach($chips as $chip)
                    <button type="button" wire:click="askQuick('{{ $chip }}')"
                            class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-sanad-goldLight hover:border-sanad-gold transition">
                        {{ $chip }}
                    </button>
                @endforeach
            </div>

            <!-- Input Bar -->
            <form wire:submit="sendMessage" class="p-3 bg-white border-t border-sanad-border flex items-center gap-2">
                <input type="text" wire:model="input"
                       placeholder="{{ $isAr ? 'اكتب سؤالك هنا...' : 'Type your question...' }}"
                       class="flex-1 rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:border-sanad-primary">
                <button type="submit" wire:loading.attr="disabled"
                        class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white text-xs font-extrabold hover:shadow-md transition">
                    {{ $isAr ? 'إرسال' : 'Send' }}
                </button>
            </form>
        </div>
    @endif

    <!-- Floating Launcher Button -->
    <button type="button" wire:click="toggle"
            class="btn-shimmer group flex items-center gap-2.5 px-5 py-3.5 rounded-full bg-gradient-to-r from-sanad-primary via-sanad-emerald to-sanad-primary text-white shadow-xl shadow-sanad-primary/30 hover:scale-105 transition duration-300">
        <span class="relative flex h-3 w-3">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sanad-gold opacity-80"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-sanad-gold"></span>
        </span>
        <span class="text-xs sm:text-sm font-black">
            {{ $isOpen ? ($isAr ? 'إغلاق المحادثة' : 'Close Chat') : ($isAr ? 'مساعد أهل وسند AI' : 'Wa Sanad AI Chat') }}
        </span>
    </button>
</div>
