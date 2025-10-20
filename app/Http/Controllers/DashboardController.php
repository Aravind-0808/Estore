<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private function getDateRange($range = 'month')
    {
        switch ($range) {
            case 'today':
                return [now()->startOfDay(), now()->endOfDay()];
            case 'week':
                return [now()->startOfWeek(), now()->endOfWeek()];
            case 'month':
                return [now()->startOfMonth(), now()->endOfMonth()];
            case 'year':
                return [now()->startOfYear(), now()->endOfYear()];
            default:
                return [now()->startOfMonth(), now()->endOfMonth()];
        }
    }

    private function getDashboardMetrics($startDate, $endDate)
    {
        // 1. New Orders
        $newOrders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // 2. Revenue
        $revenue = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        // 3. New Customers
        $newCustomers = User::whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // 4. Total Products (not date-dependent)
        $totalProducts = Product::count();

        // 5. Visitors
        $visitors = User::where('created_at', '>=', now()->subDays(30))->count();

        // 6. Performance
        $totalTransactions = Transaction::whereBetween('created_at', [$startDate, $endDate])->count();
        $completedTransactions = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->count();
        $performance = $totalTransactions > 0 ? round(($completedTransactions / $totalTransactions) * 100, 1) : 0;

        // Chart Data
        $chartData = $this->getChartData($startDate, $endDate);

        return array_merge([
            'newOrders' => $newOrders,
            'revenue' => $revenue,
            'newCustomers' => $newCustomers,
            'totalProducts' => $totalProducts,
            'visitors' => $visitors,
            'performance' => $performance
        ], $chartData);
    }

    private function getChartData($startDate, $endDate)
    {
        $salesData = [];
        $ordersData = [];
        $labels = [];

        // Calculate the number of points based on date range
        $days = $startDate->diffInDays($endDate);
        $interval = $days <= 31 ? 'daily' : 'monthly';

        if ($interval === 'daily') {
            // Daily data points
            for ($date = clone $startDate; $date <= $endDate; $date->addDay()) {
                // Sales data
                $dailyRevenue = Order::whereDate('created_at', $date)
                    ->where('payment_status', 'paid')
                    ->sum('total_amount');
                $salesData[] = (float) $dailyRevenue;

                // Orders data
                $dailyOrders = Order::whereDate('created_at', $date)->count();
                $ordersData[] = $dailyOrders;

                // Labels
                $labels[] = $date->format('M j');
            }
        } else {
            // Monthly data points
            for ($date = clone $startDate; $date <= $endDate; $date->addMonth()) {
                // Sales data
                $monthlyRevenue = Order::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->where('payment_status', 'paid')
                    ->sum('total_amount');
                $salesData[] = (float) $monthlyRevenue;

                // Orders data
                $monthlyOrders = Order::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count();
                $ordersData[] = $monthlyOrders;

                // Labels
                $labels[] = $date->format('M Y');
            }
        }

        return [
            'salesData' => $salesData,
            'ordersData' => $ordersData,
            'labels' => $labels
        ];
    }

    public function index()
    {
        [$startDate, $endDate] = $this->getDateRange('month');
        $data = $this->getDashboardMetrics($startDate, $endDate);
        return view('admin.index', $data);
    }

    public function getDashboardData(Request $request)
    {
        $range = $request->input('range', 'month');
        [$startDate, $endDate] = $this->getDateRange($range);
        return response()->json($this->getDashboardMetrics($startDate, $endDate));
    }
}


