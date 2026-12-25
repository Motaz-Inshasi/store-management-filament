<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class StoreStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $outOfStock = Product::where('quantity', 0)->count();
        $value = Product::sum(DB::raw('price * quantity'));

        return [
            Stat::make('المنتجات', Product::count())
                ->icon(Heroicon::OutlinedShoppingBag),
            Stat::make('الأصناف', Category::count())
                ->icon(Heroicon::OutlinedTag),
            Stat::make('منتجات نفدت كميتها', $outOfStock)
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->description($outOfStock > 0 ? 'تحتاج إلى تعبئة' : 'كل المنتجات متوفرة')
                ->color($outOfStock > 0 ? 'danger' : 'success'),
            Stat::make('قيمة المخزون (₪)', number_format($value, 2))
                ->icon(Heroicon::OutlinedBanknotes),
        ];
    }
}
