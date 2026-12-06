@extends('layouts.cashier')

@section('title', 'Cashier Dashboard')

@section('content')
<div class="container cashier-dashboard">
    <div class="cashier-dashboard__heading">
        <div>
            <h1 class="heading">Sales Dashboard</h1>
            <p class="cashier-dashboard__date">
                {{ $reportDate->format('l, F j, Y') }}
                <span>Philippine Time (PHT)</span>
            </p>
        </div>
        <a class="cashier-dashboard__pos-link" href="{{ route('cashier.pos') }}">Open P.O.S</a>
    </div>

    <section class="cashier-dashboard__summary" aria-label="Today's sales summary">
        <article class="cashier-dashboard__card cashier-dashboard__card--primary">
            <h2>Sales Today</h2>
            <p>₱{{ number_format($salesSummary->total_sales, 2) }}</p>
            <span>Paid orders only</span>
        </article>
        <article class="cashier-dashboard__card">
            <h2>Paid Orders</h2>
            <p>{{ number_format($salesSummary->order_count) }}</p>
            <span>Transactions today</span>
        </article>
        <article class="cashier-dashboard__card">
            <h2>Cash Sales</h2>
            <p>₱{{ number_format($salesSummary->cash_sales, 2) }}</p>
            <span>Paid in cash</span>
        </article>
        <article class="cashier-dashboard__card">
            <h2>Other Payments</h2>
            <p>₱{{ number_format($nonCashSales, 2) }}</p>
            <span>Non-cash payments</span>
        </article>
    </section>

    <section class="cashier-dashboard__section">
        <div class="cashier-dashboard__section-heading">
            <h2>Sales by Payment Method</h2>
            <span>Today · PHT</span>
        </div>
        @forelse($paymentBreakdown as $payment)
            <div class="cashier-dashboard__payment-row">
                <span>{{ ucwords(str_replace(['_', '-'], ' ', $payment->payment_method)) }}</span>
                <span>{{ number_format($payment->order_count) }} {{ $payment->order_count == 1 ? 'order' : 'orders' }}</span>
                <strong>₱{{ number_format($payment->total_sales, 2) }}</strong>
            </div>
        @empty
            <p class="cashier-dashboard__empty">No paid sales recorded today.</p>
        @endforelse
    </section>

    <section class="cashier-dashboard__section">
        <div class="cashier-dashboard__section-heading">
            <h2>Recent Sales</h2>
            <a href="{{ route('cashier.transactions.index') }}">View all transactions</a>
        </div>
        <div class="cashier-dashboard__table-wrap">
            <table class="cashier-dashboard__table">
                <thead>
                    <tr>
                        <th>Receipt No.</th>
                        <th>Time (PHT)</th>
                        <th>Payment Method</th>
                        <th class="cashier-dashboard__amount">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSales as $sale)
                        <tr>
                            <td>{{ $sale->receipt_no }}</td>
                            <td>{{ \Carbon\Carbon::parse($sale->created_at)->timezone('Asia/Manila')->format('g:i A') }}</td>
                            <td>{{ ucwords(str_replace(['_', '-'], ' ', $sale->payment_method ?? 'Unknown')) }}</td>
                            <td class="cashier-dashboard__amount">₱{{ number_format($sale->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="cashier-dashboard__empty">No paid sales recorded today.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/cashier/dashboard.css') }}">
        <link rel="stylesheet" href="{{ asset('css/admin/sectionHeading.css') }}">
    @endpush
@endonce
