<?php

namespace App\Services;

use App\Models\City;
use App\Models\Governorate;
use App\Models\PickupPoint;

class DeliveryPricingService
{
    /**
     * Hierarchical delivery pricing resolution:
     * PickupPoint override -> City override -> Governorate base fee.
     */
    public function resolveDeliveryFeeUsd(
        int $governorateId,
        ?int $cityId = null,
        ?int $pickupPointId = null
    ): float {
        if ($pickupPointId) {
            $point = PickupPoint::query()->find($pickupPointId);
            if ($point && $point->delivery_fee_override_usd !== null) {
                return (float) $point->delivery_fee_override_usd;
            }
        }

        if ($cityId) {
            $city = City::query()->find($cityId);
            if ($city && $city->delivery_fee_override_usd !== null) {
                return (float) $city->delivery_fee_override_usd;
            }
        }

        $governorate = Governorate::query()->find($governorateId);

        return $governorate ? (float) $governorate->base_delivery_fee_usd : 0.0;
    }
}
