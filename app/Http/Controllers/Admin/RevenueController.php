<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $range = $request->input('range', '30_days'); // 7_days, 30_days, year

        $query = Order::where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled');

        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays(30);

        if ($range === '7_days') {
            $startDate = Carbon::now()->subDays(7);
        } elseif ($range === 'year') {
            $startDate = Carbon::now()->startOfYear();
        }

        $query->whereBetween('created_at', [$startDate, $endDate]);

        // Calculate stats
        $totalRevenue = (clone $query)->sum('total');
        $totalOrders = (clone $query)->count();
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Prepare chart data
        $chartData = $this->getChartData($query, $startDate, $endDate, $range);

        return view('admin.revenue.index', compact(
            'totalRevenue', 
            'totalOrders', 
            'averageOrderValue', 
            'chartData',
            'range'
        ));
    }

    private function getChartData($query, $startDate, $endDate, $range)
    {
        $groupBy = 'date';
        $format = 'Y-m-d';
        
        if ($range === 'year') {
            // Group by month for year view
            $orders = $query->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as date'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
            $format = 'Y-m';
            $period = \Carbon\CarbonPeriod::create($startDate, '1 month', $endDate);
        } else {
            // Group by day
            $orders = $query->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
            $period = \Carbon\CarbonPeriod::create($startDate, $endDate);
        }

        $labels = [];
        $revenues = [];
        $counts = [];

        // Fill missing dates with 0
        foreach ($period as $date) {
            $dateString = $date->format($format);
            $labels[] = $dateString;
            
            $record = $orders->firstWhere('date', $dateString);
            $revenues[] = $record ? $record->revenue : 0;
            $counts[] = $record ? $record->count : 0;
        }

        return [
            'labels' => $labels,
            'revenues' => $revenues,
            'counts' => $counts
        ];
    }
}
