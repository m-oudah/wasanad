<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @php $isAr = app()->getLocale() === 'ar'; @endphp

    <!-- Animated Gradient Banner -->
    <div class="mb-10 p-8 rounded-3xl bg-gradient-to-r from-sanad-primary via-sanad-primaryDark to-sanad-emerald text-white shadow-xl shadow-sanad-primary/15 relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 border border-white/25 text-xs font-extrabold">
                ✦ {{ $isAr ? 'فريق هديتي في خدمتك' : 'Hadeyati Support Team' }}
            </span>
            <h1 class="text-2xl sm:text-4xl font-black mt-3">
                {{ $isAr ? 'تواصل معنا' : 'Contact Us' }}
            </h1>
            <p class="text-sm sm:text-base text-white/85 mt-2 font-medium leading-relaxed">
                {{ $isAr
                    ? 'يسعدنا الإجابة عن استفسارات الأفراد والمؤسسات، ومتابعة الطلبات، وبناء شراكات التكافل الكريم لكافة محافظات قطاع غزة.'
                    : 'We are here to help individual donors, organizations, order inquiries, and solidarity partnerships across all 5 Gaza governorates.' }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Contact Info Sidebar -->
        <div class="lg:col-span-4 space-y-4">
            <div class="sanad-card bg-white rounded-3xl border border-sanad-border p-6 space-y-4">
                <h2 class="text-base font-black text-sanad-primary">
                    {{ $isAr ? 'قنوات التواصل المباشر' : 'Direct Channels' }}
                </h2>

                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-sanad-surface border border-sanad-border">
                    <span class="w-10 h-10 rounded-xl bg-sanad-primaryLight text-sanad-primary flex items-center justify-center font-black shrink-0">@</span>
                    <div>
                        <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</div>
                        <div class="text-sm font-extrabold text-sanad-primary ltr-num">info@hadeyati.com</div>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-sanad-surface border border-sanad-border">
                    <span class="w-10 h-10 rounded-xl bg-sanad-emeraldLight text-sanad-emerald flex items-center justify-center font-black shrink-0">✆</span>
                    <div>
                        <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'دعم الطلبات وواتساب' : 'Support & WhatsApp' }}</div>
                        <div class="text-sm font-extrabold text-sanad-emerald ltr-num">+970 599 000 001</div>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-sanad-goldLight/60 border border-sanad-gold/40">
                    <span class="w-10 h-10 rounded-xl bg-sanad-gold text-white flex items-center justify-center font-black shrink-0">✦</span>
                    <div>
                        <div class="text-xs font-bold text-sanad-primary">{{ $isAr ? 'نطاق التغطية' : 'Coverage' }}</div>
                        <div class="text-xs font-semibold text-slate-600 mt-0.5 leading-relaxed">
                            {{ $isAr ? 'محافظات قطاع غزة الخمس: الشمال، غزة، الوسطى، خانيونس، رفح.' : 'All 5 Gaza Strip Governorates: North, Gaza, Middle, Khan Yunis, Rafah.' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-sanad-primary to-sanad-emerald text-white rounded-3xl p-6 space-y-2 shadow-md">
                <div class="text-sm font-black">🤖 {{ $isAr ? 'تحتاج إجابة فورية؟' : 'Need an Instant Answer?' }}</div>
                <p class="text-xs text-white/85 leading-relaxed">
                    {{ $isAr
                        ? 'اضغط على أيقونة مساعد هديتي الذكي أسفل الشاشة للحصول على إجابات فورية حول السلال، الأسعار، Blind OTP، وطرق الدفع.'
                        : 'Click the Hadeyati AI Assistant button at the bottom corner for instant answers on baskets, pricing, Blind OTP, and payments.' }}
                </p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-8">
            <div class="bg-white rounded-3xl border border-sanad-border p-6 sm:p-8 shadow-md shadow-sanad-primary/5">
                @if($submittedTicket)
                    <div class="mb-6 rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/40 p-5 text-sanad-emeraldDark space-y-1">
                        <div class="font-black text-base">✓ {{ $isAr ? 'تم استلام رسالتك بنجاح!' : 'Your Message Has Been Received!' }}</div>
                        <p class="text-xs sm:text-sm font-semibold">
                            {{ $isAr ? 'رقم التذكرة المرجعي الخاص بك:' : 'Your reference ticket number:' }}
                            <span class="ltr-num font-black text-sanad-primary bg-white px-2.5 py-0.5 rounded-lg border border-sanad-emerald/30">{{ $submittedTicket }}</span>
                        </p>
                    </div>
                @endif

                <form wire:submit="submit" class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'الاسم الكامل' : 'Full Name' }}</label>
                            <input type="text" wire:model="name" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                            @error('name') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                            <input type="email" wire:model="email" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                            @error('email') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'رقم الجوال (اختياري)' : 'Phone (Optional)' }}</label>
                            <input type="text" wire:model="phone" dir="ltr" placeholder="+97059..." class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'نوع الاستفسار' : 'Inquiry Type' }}</label>
                            <select wire:model="inquiryType" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-3 text-sm font-bold focus:outline-none focus:border-sanad-primary">
                                <option value="individual">{{ $isAr ? 'إهداء أفراد' : 'Individual Gifting' }}</option>
                                <option value="organization">{{ $isAr ? 'مؤسسات وكميات' : 'Organizations & Bulk' }}</option>
                                <option value="order_support">{{ $isAr ? 'متابعة طلب' : 'Order Support' }}</option>
                                <option value="partnership">{{ $isAr ? 'شراكة وتعاون' : 'Partnership' }}</option>
                                <option value="other">{{ $isAr ? 'أخرى' : 'Other' }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'رقم الطلب (إن وجد)' : 'Order # (Optional)' }}</label>
                            <input type="text" wire:model="orderNumber" dir="ltr" placeholder="WS-..." class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-bold focus:outline-none focus:border-sanad-primary">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'عنوان الرسالة' : 'Subject' }}</label>
                        <input type="text" wire:model="subject" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                        @error('subject') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'نص الرسالة' : 'Message' }}</label>
                        <textarea wire:model="message" rows="4" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-medium focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15"></textarea>
                        @error('message') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Google reCAPTCHA v2 Verification -->
                    <div class="space-y-2">
                        <div wire:ignore>
                            <div id="sanad-recaptcha-container" class="inline-block"></div>
                        </div>
                        @error('recaptchaToken')
                            <span class="text-xs text-red-600 font-bold block">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" wire:loading.attr="disabled"
                            class="btn-shimmer px-8 py-3.5 rounded-2xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white font-extrabold text-sm hover:shadow-lg hover:shadow-sanad-primary/25 hover:-translate-y-0.5 transition duration-300">
                        <span wire:loading.remove>{{ $isAr ? 'إرسال الرسالة' : 'Send Message' }}</span>
                        <span wire:loading>{{ $isAr ? 'جاري الإرسال...' : 'Sending...' }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        window.sanadRecaptchaWidgetId = null;

        window.initSanadRecaptcha = function () {
            const container = document.getElementById('sanad-recaptcha-container');
            if (!container || typeof grecaptcha === 'undefined' || container.childElementCount > 0) {
                return;
            }
            window.sanadRecaptchaWidgetId = grecaptcha.render(container, {
                sitekey: @js($recaptchaSiteKey),
                callback: function (token) {
                    const comp = Livewire.find(@js($this->getId()));
                    if (comp) comp.set('recaptchaToken', token);
                },
                'expired-callback': function () {
                    const comp = Livewire.find(@js($this->getId()));
                    if (comp) comp.set('recaptchaToken', '');
                }
            });
        };

        document.addEventListener('livewire:init', function () {
            Livewire.on('reset-recaptcha', function () {
                if (typeof grecaptcha !== 'undefined' && window.sanadRecaptchaWidgetId !== null) {
                    grecaptcha.reset(window.sanadRecaptchaWidgetId);
                }
            });
        });
    </script>
    <script src="https://www.google.com/recaptcha/api.js?onload=initSanadRecaptcha&render=explicit&hl={{ $isAr ? 'ar' : 'en' }}" async defer></script>
</div>
