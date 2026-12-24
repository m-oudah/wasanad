<?php

namespace App\Services;

use App\Models\Governorate;
use App\Models\Item;
use Illuminate\Support\Facades\Http;

class SanadAiAssistantService
{
    public function __construct(
        protected CurrencyService $currencyService
    ) {}

    /**
     * Generate a helpful, bilingual (AR/EN) reply grounded in live Wa Sanad data.
     * Automatically uses Gemini API when GEMINI_API_KEY is configured, with a smart
     * live-database fallback so the chatbot always works seamlessly offline/locally.
     */
    public function reply(string $userMessage, string $locale = 'ar', string $currency = 'USD'): string
    {
        $clean = trim($userMessage);
        if ($clean === '') {
            return $locale === 'ar'
                ? 'أهلاً بك في مساعد أهل وسند الذكي! كيف يمكنني مساعدتك اليوم؟'
                : 'Welcome to Wa Sanad AI Assistant! How can I help you today?';
        }

        // Optional live Gemini API integration if user adds GEMINI_API_KEY in .env
        $geminiKey = env('GEMINI_API_KEY');
        if (!empty($geminiKey)) {
            $liveReply = $this->callGemini($clean, $locale, $currency, $geminiKey);
            if ($liveReply) {
                return $liveReply;
            }
        }

        return $this->localSmartReply($clean, $locale, $currency);
    }

    protected function callGemini(string $prompt, string $locale, string $currency, string $apiKey): ?string
    {
        try {
            $catalogSummary = Item::query()->where('is_active', true)->orderBy('sort_order')->get()
                ->map(fn (Item $i) => "- {$i->name_ar} ({$i->name_en}): " . $this->currencyService->format((float) $i->price_usd, $currency))
                ->implode("\n");

            $system = "You are the official AI assistant for Wa Sanad (أهل وسند - wasanad.com), a privacy-first dignified gifting platform serving all 5 Gaza Strip governorates (North, Gaza, Middle, Khan Yunis, Rafah). "
                . "Key features: 4-step gifting checkout, 'I don't know a specific family' (Blind Pool with cooldown & strict privacy separation), Blind OTP Proof (no face photography, hashed OTP via SMS), payment via Stripe (bank card) or Jawwal Pay, currencies USD/EUR/JOD/ILS, and Organization bulk Excel portal. "
                . "Reply concisely and warmly in " . ($locale === 'ar' ? 'Arabic' : 'English') . ".\nActive catalog:\n{$catalogSummary}";

            $response = Http::timeout(8)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $system . "\n\nUser question: " . $prompt]]],
                    ],
                ]
            );

            if ($response->successful()) {
                return trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text'));
            }
        } catch (\Throwable) {
            // Fall back gracefully to live-database smart assistant
        }

        return null;
    }

    protected function localSmartReply(string $message, string $locale, string $currency): string
    {
        $lower = mb_strtolower($message);
        $isAr = $locale === 'ar';

        // 1. Catalog / Baskets / Prices
        if (preg_match('/(سل[ةه]|سلال|أصناف|اصناف|منتج|سعر|أسعار|اسعار|بكم|basket|item|price|catalog|flour|طحين|زيت)/u', $lower)) {
            $items = Item::query()->where('is_active', true)->orderBy('sort_order')->take(5)->get();
            $list = $items->map(function (Item $item) use ($isAr, $currency) {
                $name = $isAr ? $item->name_ar : $item->name_en;
                $price = $this->currencyService->format((float) $item->price_usd, $currency);
                return "• {$name} ({$price})";
            })->implode("\n");

            return $isAr
                ? "إليك أبرز السلال والأصناف المتوفرة حالياً على أهل وسند:\n{$list}\n\nيمكنك اختيار أي صنف من الصفحة الرئيسية وإتمام الإهداء في 4 خطوات سهلة."
                : "Here are the top baskets and items currently available on Wa Sanad:\n{$list}\n\nSelect any item on the homepage to complete your gift in 4 simple steps.";
        }

        // 2. Blind Pool ("I don't know a specific family")
        if (preg_match('/(لا أعرف|لا اعرف|عائل[ةه]|مجهول|أسر[ةه]|اسر[ةه]|blind|pool|family|تبريد|cooldown)/u', $lower)) {
            return $isAr
                ? "ميزة «لا أعرف عائلة معينة» (Blind Pool) تتيح لك إهداء أسرة موثقة تلقائياً من سجلنا المعتمد في المحافظة التي تختارها. يتم فصل بيانات الأسرة تماماً عن المشتري لحفظ الكرامة، مع تطبيق فترة تبريد (Cooldown) تمنع تكرار الإسناد لنفس الأسرة."
                : "Our “I Don’t Know a Specific Family” (Blind Pool) feature automatically matches your gift with a verified family in your selected governorate, keeping their PII completely separated from the donor and enforcing a cooldown period to ensure fair distribution.";
        }

        // 3. Blind OTP & Privacy
        if (preg_match('/(otp|خصوصي|كرام|تصوير|صور|توثيق|رمز|كود|privacy|verify|proof)/u', $lower)) {
            return $isAr
                ? "في أهل وسند، الخصوصية أولاً: لا نُصوّر وجوه المستفيدين نهائياً. يتم التوثيق عبر نظام التحقق الأعمى (Blind OTP)؛ حيث يُرسل رمز سري عبر SMS للمستفيد فقط ويُخزّن مشفراً (Hashed)، وعند التسليم يقدمه المستفيد للموزع لتأكيد الاستلام بأمان تام."
                : "Privacy comes first at Wa Sanad: zero face photography. Handover is verified via Blind OTP — a hashed private code sent via SMS exclusively to the recipient and checked blindly by the field distributor upon delivery.";
        }

        // 4. Payment Methods (Stripe & Jawwal Pay) & Currencies
        if (preg_match('/(دفع|بطاق|فيزا|ماستر|جوال|stripe|jawwal|pay|عمل[ةه]|دولار|شيكل|دينار|يورو|currency)/u', $lower)) {
            return $isAr
                ? "طرق الدفع المتاحة لدينا في الخطوة الرابعة من الشراء هي:\n• البطاقة البنكية الدولية (Stripe — Visa / Mastercard)\n• محفظة جوال بي الفلسطينية (Jawwal Pay)\n\nوندعم العملات: USD، EUR، JOD، ILS مع تثبيت السعر وسعر الصرف لحظة الدفع."
                : "We support two secure payment methods in Step 4 of checkout:\n• International Bank Card (Stripe — Visa / Mastercard)\n• Palestinian Jawwal Pay e-wallet\n\nSupported currencies: USD, EUR, JOD, and ILS with locked price & FX snapshots.";
        }

        // 5. Governorates & Delivery
        if (preg_match('/(محافظ|توصيل|غزة|شمال|وسطى|خانيونس|رفح|نقط[ةه]|استلام|deliver|gaza|rafah|khan|north|pickup)/u', $lower)) {
            $govs = Governorate::query()->where('is_active', true)->orderBy('sort_order')->get()
                ->map(fn (Governorate $g) => $isAr ? $g->name_ar : $g->name_en)
                ->implode($isAr ? '، ' : ', ');

            return $isAr
                ? "نغطي كافة محافظات قطاع غزة الخمس: {$govs}.\nيمكنك اختيار التوصيل المباشر لعنوان المستفيد بتسعيرة هرمية واضحة، أو الاستلام المجاني من نقاط التسليم المعتمدة."
                : "We deliver across all 5 Gaza Strip governorates: {$govs}.\nYou can choose direct delivery with clear hierarchical fees or free pickup from our dignified pickup hubs.";
        }

        // 6. Organizations & Bulk Excel
        if (preg_match('/(مؤسس|جمعي|كمي|إكسل|اكسل|excel|org|bulk|تقرير|تقارير|batch)/u', $lower)) {
            return $isAr
                ? "بوابة المؤسسات تتيح طلب كميات كبيرة، وتحميل قالب Excel/CSV ثنائي اللغة يتحقق تلقائياً من الأرقام الفلسطينية والمخزون عبر Queues، مع متابعة لحظية وتصدير تقارير إغلاق تفصل بين التسليم عبر Blind OTP والتسليم الاستثنائي."
                : "Our Organization Portal supports bulk campaigns, bilingual Excel/CSV imports validated via queues, live tracking, and closure reports distinguishing Blind OTP vs supervisor exception deliveries.";
        }

        // 7. Contact / Support / Greeting
        if (preg_match('/(تواصل|دعم|مساعد|شكوى|استفسار|هاتف|إيميل|ايميل|contact|support|help|hello|مرحبا|السلام)/u', $lower)) {
            return $isAr
                ? "أهلاً بك في منصة أهل وسند! يسعدني مساعدتك في أي استفسار حول السلال، التوصيل، ميزة «لا أعرف عائلة معينة»، الدفع عبر Stripe أو جوال بي، أو بوابة المؤسسات. وللتواصل المباشر مع فريقنا يمكنك زيارة صفحة «تواصل معنا» أو مراسلتنا على info@wasanad.com."
                : "Hello! Welcome to Wa Sanad. I can help you with baskets, delivery across Gaza, the Blind Pool feature, Stripe/Jawwal Pay payments, or organization campaigns. You can also reach our team directly via the Contact Us page or info@wasanad.com.";
        }

        return $isAr
            ? "شكراً لتواصلك مع مساعد أهل وسند الذكي. يمكنك سؤالي عن:\n• السلال والأصناف والأسعار المتوفرة\n• ميزة «لا أعرف عائلة معينة» والخصوصية (Blind OTP)\n• طرق الدفع (البطاقة البنكية Stripe أو جوال بي)\n• التوصيل لمحافظات قطاع غزة الخمس أو بوابة المؤسسات."
            : "Thank you for messaging Wa Sanad AI Assistant! You can ask me about:\n• Available baskets, items & prices\n• “I don’t know a specific family” & Blind OTP privacy\n• Payment methods (Stripe or Jawwal Pay)\n• Delivery across all 5 Gaza governorates or Organization bulk orders.";
    }
}
