<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\Category;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Statistiques extends Page
{
    protected static string $view = 'filament.pages.statistiques';
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Statistiques';
    protected static ?int $navigationSort = 1;

    // Statistiques globales
    public function getTotalProducts(): int
    {
        return Product::count();
    }

    public function getTotalOrders(): int
    {
        return Order::count();
    }

    public function getTotalRevenue(): float
    {
        return Order::sum('total_amount');
    }

    public function getTotalCustomers(): int
    {
        return User::where('role', '!=', 'admin')->count();
    }

    // Statistiques des commandes
    public function getOrdersByStatus(): array
    {
        return Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    public function getOrdersByPaymentMethod(): array
    {
        return Order::select('payment_method', DB::raw('count(*) as total'))
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method')
            ->toArray();
    }

    public function getOrdersWithPayment(): int
    {
        return Order::whereHas('payments')->count();
    }

    public function getOrdersWithoutPayment(): int
    {
        return Order::whereDoesntHave('payments')->count();
    }

    // Statistiques des ventes
    public function getMonthlySales(): array
    {
        $lastSixMonths = collect(range(0, 5))->map(function ($i) {
            $date = Carbon::now()->subMonths($i);
            return [
                'month' => $date->format('m'),
                'month_name' => $date->format('F'),
                'year' => $date->format('Y'),
            ];
        })->reverse();

        $salesData = [];
        $revenueData = [];

        foreach ($lastSixMonths as $month) {
            $count = Order::whereYear('created_at', $month['year'])
                ->whereMonth('created_at', $month['month'])
                ->count();

            $revenue = Order::whereYear('created_at', $month['year'])
                ->whereMonth('created_at', $month['month'])
                ->sum('total_amount');

            $salesData[$month['month_name']] = $count;
            $revenueData[$month['month_name']] = $revenue;
        }

        return [
            'counts' => $salesData,
            'revenue' => $revenueData
        ];
    }




    // Répartition par marque
    public function getSalesByBrand(): array
    {
        return OrderLine::join('products', 'order_lines.product_id', '=', 'products.id')
            ->join('brands', 'products.brand_id', '=', 'brands.id')
            ->select('brands.name', DB::raw('SUM(order_lines.quantity) as total_quantity'), DB::raw('SUM(order_lines.total_price) as total_revenue'))
            ->groupBy('brands.name')
            ->orderByDesc('total_revenue')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->name => [
                    'quantity' => $item->total_quantity,
                    'revenue' => $item->total_revenue
                ]];
            })
            ->toArray();
    }

    // Panier moyen
    public function getAverageOrderValue(): float
    {
        return Order::avg('total_amount') ?? 0;
    }




    // Ventes journalières sur les 7 derniers jours
    public function getDailySalesLastWeek(): array
    {
        $lastSevenDays = collect(range(0, 6))->map(function ($i) {
            $date = Carbon::now()->subDays($i);
            return [
                'date' => $date->format('Y-m-d'),
                'day' => $date->format('d'),
                'day_name' => $date->format('D'),
            ];
        })->reverse();

        $salesData = [];
        $revenueData = [];

        foreach ($lastSevenDays as $day) {
            $count = Order::whereDate('created_at', $day['date'])->count();
            $revenue = Order::whereDate('created_at', $day['date'])->sum('total_amount');

            $salesData[$day['day_name']] = $count;
            $revenueData[$day['day_name']] = $revenue;
        }

        return [
            'counts' => $salesData,
            'revenue' => $revenueData
        ];
    }

    // Méthode à ajouter dans la classe Statistiques 
    public function getTopSellingProducts(): array
    {
        return OrderLine::join('products', 'order_lines.product_id', '=', 'products.id')
            ->select(
                'products.id',
                'products.name',
                'products.price',
                DB::raw('SUM(order_lines.quantity) as total_quantity'),
                DB::raw('SUM(order_lines.total_price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.price')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get()
            ->toArray();
    }

    public static function canAccess(): bool
    {
        // Vérifier que l'utilisateur authentifié a l'ID 1
        return auth()->check() && (auth()->user()->role == 2);
    }
}
