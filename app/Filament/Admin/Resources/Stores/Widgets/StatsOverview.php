<?php

namespace App\Filament\Admin\Resources\Stores\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use App\Models\Store;
use App\Models\Product;
use App\Models\User;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalLojas = Store::count();
        $totalProdutos = Product::count();
        $totalUsuarios = User::count();

        return [
            Stat::make('Total de Lojas', $totalLojas)
                ->description('Lojas cadastradas no sistema')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color('primary'),

            Stat::make('Total de Produtos', $totalProdutos)
                ->description('Produtos cadastrados no sistema')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),

            Stat::make('Total de Usuários', $totalUsuarios)
                ->description('Usuários cadastrados')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
        ];
    }
}
