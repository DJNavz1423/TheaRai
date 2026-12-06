<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CashierDashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $manilaNow = now('Asia/Manila');
        $startOfDay = $manilaNow->copy()->startOfDay();
        $endOfDay = $manilaNow->copy()->endOfDay();

        $paidOrders = DB::table('laravel.orders')
            ->where('branch_id', $user->branch_id)
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$startOfDay, $endOfDay]);

        $salesSummary = (clone $paidOrders)
            ->selectRaw(
                "COALESCE(SUM(total_amount), 0) as total_sales,
                COUNT(*) as order_count,
                COALESCE(SUM(CASE WHEN LOWER(payment_method) = 'cash' THEN total_amount ELSE 0 END), 0) as cash_sales"
            )
            ->first();

        $paymentBreakdown = (clone $paidOrders)
            ->selectRaw(
                "COALESCE(payment_method, 'unknown') as payment_method,
                COUNT(*) as order_count,
                COALESCE(SUM(total_amount), 0) as total_sales"
            )
            ->groupBy('payment_method')
            ->orderBy('payment_method')
            ->get();

        $recentSales = (clone $paidOrders)
            ->select(
                'id',
                'receipt_no',
                'total_amount',
                'payment_method',
                'created_at'
            )
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('cashier.dashboard', [
            'salesSummary' => $salesSummary,
            'paymentBreakdown' => $paymentBreakdown,
            'recentSales' => $recentSales,
            'reportDate' => $manilaNow,
            'nonCashSales' => (float) $salesSummary->total_sales - (float) $salesSummary->cash_sales,
        ]);
    }
}
