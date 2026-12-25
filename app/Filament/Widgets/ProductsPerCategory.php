<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class ProductsPerCategory extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected ?string $heading = 'عدد المنتجات في كل صنف';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '300px';

    protected ?array $options = [
        'plugins' => ['legend' => ['display' => false]],
        'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
    ];

    protected function getData(): array
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return [
            'datasets' => [
                [
                    'label' => 'عدد المنتجات',
                    'data' => $categories->pluck('products_count'),
                    'maxBarThickness' => 60,
                ],
            ],
            'labels' => $categories->pluck('name'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
