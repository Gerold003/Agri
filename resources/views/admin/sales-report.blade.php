@extends('layouts.app')

@section('title', 'Sales Reports')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Sales Reports</h1>
</div>

<!-- Date Filter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.sales-report') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="{{ $startDate->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="{{ $endDate->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary-custom">Filter</button>
                                <a href="{{ route('admin.sales-report') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Sales Summary -->
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Sales</h5>
                <h2 class="card-text">₱{{ number_format($totalSales, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Total Transactions</h5>
                <h2 class="card-text">{{ $totalTransactions }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Average Sale</h5>
                <h2 class="card-text">₱{{ number_format($averageSale, 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Sales Data -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Sales Details</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="salesTable">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Cashier</th>
                                <th>Helper</th>
                                <th>Total Amount</th>
                                <th>Cash Received</th>
                                <th>Change</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->cashier->name }}</td>
                                <td>{{ $order->helper->name }}</td>
                                <td>₱{{ number_format($order->total_amount, 2) }}</td>
                                <td>₱{{ number_format($order->cash_received, 2) }}</td>
                                <td>₱{{ number_format($order->change, 2) }}</td>
                                <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    $(document).ready(function() {
        $('#salesTable').DataTable({
            "order": [[6, "desc"]]
        });
    });
</script>
@endsection
@endsection