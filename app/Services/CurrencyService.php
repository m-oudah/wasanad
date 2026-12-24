<?php

namespace App\Services;

use App\Models\CurrencyRate;
use Illuminate\Support\Collection;

class CurrencyService
{
    public function activeCurrencies(): Collection
    {
        return CurrencyRate::query()->where('is_active', true)->get();
    }

    public function getRate(string $currencyCode): CurrencyRate
    {
        $code = strtoupper($currencyCode);

        return CurrencyRate::query()
            ->where('code', $code)
            ->where('is_active', true)
            ->first()
            ?? CurrencyRate::query()->where('code', 'USD')->first()
            ?? new CurrencyRate([
                'code' => 'USD',
                'symbol' => '$',
                'name_ar' => 'دولار أمريكي',
                'name_en' => 'US Dollar',
                'rate_from_usd' => 1.0,
            ]);
    }

    public function convertFromUsd(float $amountUsd, string $currencyCode): float
    {
        $rate = $this->getRate($currencyCode);
        return round($amountUsd * (float) $rate->rate_from_usd, 2);
    }

    public function format(float $amountUsd, ?string $currencyCode = null): string
    {
        $code = strtoupper($currencyCode ?? session('currency', 'ILS'));
        $rate = $this->getRate($code);
        $converted = round($amountUsd * (float) $rate->rate_from_usd, 2);

        return match ($rate->code) {
            'USD' => '$' . number_format($converted, 2),
            'EUR' => '€' . number_format($converted, 2),
            'JOD' => number_format($converted, 2) . ' ' . $rate->symbol,
            'ILS' => '₪' . number_format($converted, 2),
            default => number_format($converted, 2) . ' ' . $rate->code,
        };
    }
}
