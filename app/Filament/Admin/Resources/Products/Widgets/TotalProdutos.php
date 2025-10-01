<?php

namespace App\Filament\Admin\Resources\Products\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Product;
use Illuminate\Support\Carbon;


class TotalProdutos extends ChartWidget
{
    protected ?string $heading = 'Total Produtos';

    protected function getData(): array
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $totalProdutos = Product::whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Produtos cadastrados este mês',
                    'data' => [$totalProdutos],
                    'backgroundColor' => '#36A2EB',
                    'borderColor' => '#9BD0F5',
                ],
            ],
            'labels' => [Carbon::now()->format('M/Y')],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
