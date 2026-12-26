<?php

namespace Tests\Feature;

use App\Livewire\AiChatbot;
use App\Livewire\ContactPage;
use App\Livewire\GiftCheckout;
use App\Livewire\OrganizationCampaignCreate;
use App\Models\BeneficiaryPool;
use App\Models\ContactMessage;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderVerification;
use App\Models\User;
use App\Services\BlindOtpService;
use App\Services\BlindPoolService;
use App\Services\OrdersCounterService;
use App\Services\SmsService;
use Database\Seeders\WaSanadSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class WaSanadCoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(WaSanadSeeder::class);
    }

    public function test_homepage_renders_in_arabic_rtl_and_english_ltr(): void
    {
        $responseAr = $this->get('/');
        $responseAr->assertOk();
        $responseAr->assertSee('dir="rtl"', false);
        $responseAr->assertSee('أهل');
        $responseAr->assertSee('سلة الكرامة العائلية المتكاملة');

        $responseEn = $this->withSession(['locale' => 'en'])->get('/');
        $responseEn->assertOk();
        $responseEn->assertSee('dir="ltr"', false);
        $responseEn->assertSee('Al-Karama Complete Family Basket');
    }

    public function test_orders_counter_service_increments_once_and_decrements_on_refund(): void
    {
        $gov = Governorate::query()->where('code', 'gaza')->firstOrFail();
        $item = Item::query()->where('slug', 'al-karama-family-basket')->firstOrFail();
        $initialCount = $item->orders_count;

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'order_type' => 'individual',
            'fulfillment_mode' => 'specific_recipient',
            'governorate_id' => $gov->id,
            'recipient_name_encrypted' => 'Test Family',
            'recipient_phone_encrypted' => '+970599123456',
            'currency' => 'USD',
            'fx_rate_snapshot' => 1.0,
            'subtotal_usd' => 130.00,
            'total_usd' => 134.00,
            'total_charged' => 134.00,
            'payment_status' => 'pending',
            'delivery_status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'item_id' => $item->id,
            'item_name_ar_snapshot' => $item->name_ar,
            'item_name_en_snapshot' => $item->name_en,
            'unit_price_usd_snapshot' => $item->price_usd,
            'quantity' => 2,
            'line_total_usd_snapshot' => 130.00,
        ]);

        $service = app(OrdersCounterService::class);
        $service->markOrderPaidAndIncrementCounters($order, 'stripe', 'STR-123');
        // Calling a second time must be idempotent (guarded by orders_counted_at)
        $service->markOrderPaidAndIncrementCounters($order, 'stripe', 'STR-123');

        $this->assertEquals($initialCount + 2, $item->fresh()->orders_count);
        $this->assertNotNull($order->fresh()->orders_counted_at);

        // Full refund decrements safely
        $service->markOrderRefundedAndDecrementCounters($order);
        $this->assertEquals($initialCount, $item->fresh()->orders_count);
        $this->assertNull($order->fresh()->orders_counted_at);
        $this->assertEquals('refunded', $order->fresh()->payment_status);
    }

    public function test_blind_otp_hides_hash_and_verifies_correctly(): void
    {
        $gov = Governorate::query()->where('code', 'gaza')->firstOrFail();
        $distributor = User::query()->where('email', 'distributor@hadeyati.com')->firstOrFail();

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'order_type' => 'individual',
            'fulfillment_mode' => 'specific_recipient',
            'governorate_id' => $gov->id,
            'recipient_name_encrypted' => 'Family A',
            'recipient_phone_encrypted' => '+970599111222',
            'currency' => 'USD',
            'fx_rate_snapshot' => 1.0,
            'subtotal_usd' => 50,
            'total_usd' => 54,
            'total_charged' => 54,
            'payment_status' => 'paid',
            'delivery_status' => 'pending',
        ]);

        $rawOtp = '482910';
        $verification = OrderVerification::create([
            'order_id' => $order->id,
            'otp_hash' => Hash::make($rawOtp),
            'otp_sent_at' => now(),
            'otp_expires_at' => now()->addHour(),
            'verification_method' => 'pending',
        ]);

        // otp_hash must never be serialized
        $this->assertArrayNotHasKey('otp_hash', $verification->toArray());

        $service = app(BlindOtpService::class);
        $bad = $service->verifyOtp($order, '000000', $distributor);
        $this->assertFalse($bad['success']);
        $this->assertEquals(1, $verification->fresh()->attempts_count);

        $good = $service->verifyOtp($order, $rawOtp, $distributor);
        $this->assertTrue($good['success']);
        $this->assertEquals('delivered_otp', $order->fresh()->delivery_status);
        $this->assertEquals('blind_otp', $verification->fresh()->verification_method);
    }

    public function test_blind_pool_respects_cooldown_and_hides_pii_from_donor(): void
    {
        $gov = Governorate::query()->where('code', 'rafah')->firstOrFail();
        $poolService = app(BlindPoolService::class);

        $first = $poolService->assignFamily($gov->id);
        $second = $poolService->assignFamily($gov->id);
        $third = $poolService->assignFamily($gov->id); // Only 2 seeded families in Rafah

        $this->assertNotNull($first);
        $this->assertNotNull($second);
        $this->assertNotEquals($first->id, $second->id);
        $this->assertNull($third);

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'order_type' => 'individual',
            'fulfillment_mode' => 'blind_pool',
            'beneficiary_pool_id' => $first->id,
            'governorate_id' => $gov->id,
            'currency' => 'USD',
            'fx_rate_snapshot' => 1.0,
            'subtotal_usd' => 65,
            'total_usd' => 70,
            'total_charged' => 70,
            'payment_status' => 'paid',
            'delivery_status' => 'pending',
        ]);

        $this->assertStringContainsString($first->code, $order->donorSafeRecipientLabel());
        $this->assertStringNotContainsString($first->full_name_encrypted, $order->donorSafeRecipientLabel());
    }

    public function test_palestinian_phone_normalization(): void
    {
        $this->assertEquals('+970599123456', SmsService::normalizePalestinianPhone('0599123456'));
        $this->assertEquals('+970569123456', SmsService::normalizePalestinianPhone('+970569123456'));
        $this->assertEquals('+972599123456', SmsService::normalizePalestinianPhone('00972599123456'));
        $this->assertNull(SmsService::normalizePalestinianPhone('12345'));
    }

    public function test_gift_checkout_four_step_wizard_with_jawwal_pay(): void
    {
        $gov = Governorate::query()->where('code', 'gaza')->firstOrFail();

        Livewire::test(GiftCheckout::class)
            ->assertSet('currentStep', 1)
            // Step 1: Customize basket items (increment first component, delete last component)
            ->call('incrementComponent', 0)
            ->call('nextStep')
            ->assertSet('currentStep', 2)
            // Step 2: Recipient
            ->set('fulfillmentMode', 'specific_recipient')
            ->set('recipientName', 'عائلة أبو سليم')
            ->set('recipientPhone', '0599123456')
            ->call('nextStep')
            ->assertSet('currentStep', 3)
            // Step 3: Delivery Address
            ->set('governorateId', $gov->id)
            ->set('recipientAddress', 'غزة - الرمال - قرب المستشفى')
            ->call('nextStep')
            ->assertSet('currentStep', 4)
            // Step 4: Packaging
            ->set('giftMessage', 'هدية كريمة من هديتي')
            ->set('hideSender', true)
            ->call('nextStep')
            ->assertSet('currentStep', 5)
            // Step 5: Payment (Jawwal Pay)
            ->set('donorName', 'أحمد المانح')
            ->set('donorEmail', 'donor@example.com')
            ->set('paymentGateway', 'jawwal_pay')
            ->set('jawwalPayPhone', '0599887766')
            ->call('submitOrder')
            ->assertHasNoErrors();

        $order = Order::query()->latest('id')->first();
        $this->assertNotNull($order);
        $this->assertEquals('jawwal_pay', $order->payment_gateway);
        $this->assertEquals('paid', $order->payment_status);
        $this->assertNotNull($order->orders_counted_at);
        $this->assertTrue($order->hide_sender);

        // Verify signed invoice view & download routes
        $signedView = \Illuminate\Support\Facades\URL::signedRoute('orders.invoice', ['orderNumber' => $order->order_number]);
        $signedDownload = \Illuminate\Support\Facades\URL::signedRoute('orders.invoice.download', ['orderNumber' => $order->order_number]);

        $this->get($signedView)->assertOk()->assertSee($order->order_number)->assertSee('عائلة أبو سليم');
        $this->get($signedDownload)->assertOk()->assertHeader('content-disposition', 'attachment; filename="hadeyati-invoice-' . $order->order_number . '.html"');
    }

    public function test_contact_page_saves_ticket_and_ai_chatbot_responds(): void
    {
        $this->get('/contact')->assertOk()->assertSee('تواصل معنا');
        $this->get('/gifts')->assertOk()->assertSee('السلال والهدايا والأصناف الأساسية');
        $this->get('/for-organizations')->assertOk()->assertSee('خدمات المؤسسات والجمعيات');
        $this->get('/for-distributors')->assertOk()->assertSee('خدمات الموزعين الميدانيين');

        Livewire::test(ContactPage::class)
            ->set('name', 'سامي المانح')
            ->set('email', 'sami@example.com')
            ->set('inquiryType', 'individual')
            ->set('subject', 'استفسار عن سلة الكرامة')
            ->set('message', 'هل يمكن التوصيل إلى محافظة خانيونس هذا الأسبوع؟')
            ->call('submit')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'sami@example.com',
            'subject' => 'استفسار عن سلة الكرامة',
        ]);

        Livewire::test(AiChatbot::class)
            ->call('toggle')
            ->assertSet('isOpen', true)
            ->call('askQuick', 'ما هي السلال المتوفرة؟')
            ->assertSee('سلة الكرامة العائلية المتكاملة');
    }

    public function test_role_dashboards_render_dedicated_layout_and_enforce_isolation(): void
    {
        $admin = User::query()->where('email', 'admin@hadeyati.com')->firstOrFail();
        $org = User::query()->where('email', 'org@hadeyati.com')->firstOrFail();
        $distributor = User::query()->where('email', 'distributor@hadeyati.com')->firstOrFail();
        $customer = User::query()->where('email', 'customer@hadeyati.com')->firstOrFail();

        $this->get('/register')->assertOk()->assertSee('إنشاء حساب مشتري');
        $this->actingAs($customer)->get('/my-gifts')->assertOk()->assertSee('سجل مشترياتي وتتبع حالة التوصيل')->assertSee('WS-CUST-2001');
        $this->actingAs($customer)->get('/my-gifts?tab=beneficiaries')->assertOk()->assertSee('سجل المستفيدين من مشترياتي')->assertSee('عائلة أبو فادي الشوا');
        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/organization')->assertForbidden();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('لوحة مدير النظام')->assertSee('نظرة عامة');
        $this->actingAs($admin)->get('/admin/baskets')->assertOk()->assertSee('إدارة السلال')->assertSee('أضف سلة جديدة');
        $this->actingAs($admin)->get('/admin/catalog')->assertOk()->assertSee('إدارة الأصناف')->assertSee('أضف صنف جديد')->assertDontSee('إدارة المخزون حسب المحافظة');
        $this->actingAs($admin)->get('/admin/pricing')->assertOk()->assertSee('تسعيرة المحافظات');
        $this->actingAs($org)->get('/organization')->assertOk()->assertSee('لوحة المؤسسة / المبادر');
        $this->actingAs($org)->get('/organization?tab=beneficiaries')->assertOk()->assertSee('جدول المستفيدين وبيانات الاستفادة السابقة');
        $this->actingAs($org)->get('/organization?tab=candidates')->assertOk()->assertSee('قائمة المرشحين المطروحين للاستفادة الجديدة');
        $this->actingAs($org)->get('/organization/campaigns/create')->assertOk()->assertSee('إنشاء حملة إهداء جديدة')->assertSee('استيراد الأسماء من ملف Excel');
        $this->actingAs($distributor)->get('/distributor')->assertOk()->assertSee('مهام التسليم (Blind OTP)');

        // Verify creating a campaign via checkboxes
        Livewire::actingAs($org)->test(OrganizationCampaignCreate::class)
            ->set('campaignTitle', 'حملة الشتاء الموحدة')
            ->call('selectAllFiltered')
            ->call('createCampaign')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('organization_batches', [
            'title' => 'حملة الشتاء الموحدة',
        ]);

        // Strict role isolation
        $this->actingAs($org)->get('/admin')->assertForbidden();
        $this->actingAs($distributor)->get('/admin')->assertForbidden();
        $this->actingAs($distributor)->get('/organization')->assertForbidden();
    }
}
