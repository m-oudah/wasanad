<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Item;
use App\Models\Setting;
use App\Services\CurrencyService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
class GiftsCatalog extends Component
{
    #[Url]
    public ?int $categoryId = null;

    #[Url]
    public string $type = 'all'; // all | basket | single_item | custom_basket

    #[Url]
    public string $priceRange = 'all'; // all | under_120 | 120_200 | over_200 (ILS)

    #[Url]
    public string $sortBy = 'featured'; // featured | price_asc | price_desc | popular

    #[Url]
    public string $search = '';

    public ?int $selectedItemId = null;

    public function showDetails(int $itemId): void
    {
        $this->selectedItemId = $itemId;
    }

    public function closeDetails(): void
    {
        $this->selectedItemId = null;
    }

    public function resetFilters(): void
    {
        $this->categoryId = null;
        $this->type = 'all';
        $this->priceRange = 'all';
        $this->sortBy = 'featured';
        $this->search = '';
    }

    public function render(CurrencyService $currencyService)
    {
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $globalShowCounter = (bool) Setting::getValue('show_orders_counter_globally', true);
        $ilsRate = (float) $currencyService->getRate('ILS')->rate_from_usd;

        $query = Item::query()
            ->with(['category', 'basketItems', 'governorateStocks'])
            ->where('is_active', true);

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->type !== 'all') {
            $query->where('type', $this->type);
        }

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name_ar', 'like', $term)
                    ->orWhere('name_en', 'like', $term)
                    ->orWhere('short_desc_ar', 'like', $term)
                    ->orWhere('short_desc_en', 'like', $term);
            });
        }

        match ($this->sortBy) {
            'price_asc' => $query->orderBy('price_usd', 'asc'),
            'price_desc' => $query->orderBy('price_usd', 'desc'),
            'popular' => $query->orderByDesc('orders_count'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order'),
        };

        $items = $query->get()->filter(function (Item $item) use ($ilsRate) {
            $priceIls = (float) $item->price_usd * $ilsRate;

            return match ($this->priceRange) {
                'under_120' => $priceIls < 120,
                '120_200' => $priceIls >= 120 && $priceIls <= 200,
                'over_200' => $priceIls > 200,
                default => true,
            };
        });

        $modalItem = $this->selectedItemId
            ? Item::query()->with(['category', 'basketItems', 'governorateStocks.governorate'])->find($this->selectedItemId)
            : null;

        return view('livewire.gifts-catalog', [
            'categories' => $categories,
            'items' => $items,
            'modalItem' => $modalItem,
            'globalShowCounter' => $globalShowCounter,
            'currencyService' => $currencyService,
        ]);
    }
}
