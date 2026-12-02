<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Exception;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $views = Analytic::where('key', 'product_viewed')->count();
        $addedToCart = Analytic::where('key', 'product_added_to_cart')->count();
        $checkouts = Analytic::where('key', 'checkout_started')->count();
        $purchases = Analytic::where('key', 'product_purchased')->count();
        $errors = Exception::count();

        $conversion = $views > 0 ? round(($purchases / $views) * 100, 1) : 0;

        return [
            Stat::make('1. Productos Vistos', $views)
                ->description('Paso 1 del embudo')
                ->color('info'),
            Stat::make('2. Añadidos al Carrito', $addedToCart)
                ->description('Paso 2 del embudo')
                ->color('warning'),
            Stat::make('3. Checkouts Iniciados', $checkouts)
                ->description('Paso 3 del embudo')
                ->color('primary'),
            Stat::make('4. Productos Comprados', $purchases)
                ->description("Conversión vista -> compra: {$conversion}%")
                ->color('success'),
            Stat::make('Excepciones Registradas', $errors)
                ->description('Errores capturados en BD')
                ->color($errors > 0 ? 'danger' : 'gray'),
        ];
    }
}