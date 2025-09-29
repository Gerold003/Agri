@extends('layouts.app')

@section('title', 'Process Order')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Process Order #{{ $order->order_number }}</h1>
    <a href="{{ route('cashier.dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-cart-check"></i> Order Details from Helper
                </h5>
            </div>
            <div class="card-body">
                <!-- Order Items -->
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Unit</th>
                                <th>Quantity</th>
                                <th>Price/Unit</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->product->product_name }}</strong>
                                    <br><small class="text-muted">{{ $item->product->brand }}</small>
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($item->unit == 'sack') bg-warning text-dark
                                        @elseif($item->unit == 'kilo') bg-info
                                        @else bg-secondary @endif">
                                        {{ ucfirst($item->unit) }}
                                        @if($item->unit == 'kilo')
                                            <small>(50 kilos = 1 sack)</small>
                                        @endif
                                    </span>
                                </td>
                                <td>{{ number_format($item->quantity, 2) }}</td>
                                <td>₱{{ number_format($item->price, 2) }}</td>
                                <td>₱{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-success">
                                <td colspan="4" class="text-end"><strong>Total Amount:</strong></td>
                                <td><strong>₱{{ number_format($totalAmount, 2) }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Payment Form -->
                <form method="POST" action="{{ route('cashier.complete-order', $order->id) }}" id="paymentForm">
                    @csrf
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="total_amount" class="form-label">Total Amount</label>
                                <input type="text" class="form-control bg-light" id="total_amount" value="₱{{ number_format($totalAmount, 2) }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="cash_received" class="form-label">Cash Received *</label>
                                <input type="number" step="0.01" class="form-control" id="cash_received" name="cash_received" required min="0" oninput="calculateChange()" autofocus>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="change" class="form-label">Change</label>
                                <input type="text" class="form-control bg-light" id="change" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <small>
                            <strong>Helper:</strong> {{ $order->helper->name }}<br>
                            <strong>Order Prepared:</strong> {{ $order->created_at->format('M d, Y H:i') }}<br>
                            <strong>Items Count:</strong> {{ $order->items->count() }} items
                        </small>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-lg w-100" id="completeBtn" disabled>
                        <i class="bi bi-check-circle"></i> Complete Transaction & Update Inventory
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Inventory Impact Preview -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-box-arrow-down"></i> Inventory Impact
                </h5>
            </div>
            <div class="card-body">
                <h6>After this transaction, inventory will deduct:</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Unit</th>
                                <th>Qty</th>
                                <th>Inventory Effect</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td><small>{{ $item->product->product_name }}</small></td>
                                <td>
                                    <span class="badge bg-secondary">{{ $item->unit }}</span>
                                </td>
                                <td>{{ number_format($item->quantity, 2) }}</td>
                                <td>
                                    <small>
                                        @if($item->unit == 'sack')
                                            -{{ $item->quantity }} sacks
                                        @elseif($item->unit == 'piece')
                                            -{{ $item->quantity }} pieces
                                        @elseif($item->unit == 'kilo')
                                            -{{ number_format($item->quantity / 50, 2) }} sacks
                                            <br><small class="text-muted">({{ $item->quantity }} kilos)</small>
                                        @endif
                                    </small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="alert alert-warning mt-3">
                    <small>
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Note:</strong> 1 Sack = 50 Kilos conversion will be applied automatically.
                    </small>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="setExactAmount()">
                        <i class="bi bi-currency-dollar"></i> Exact Amount
                    </button>
                    <button type="button" class="btn btn-outline-success" onclick="setCommonAmount(1000)">
                        ₱1,000
                    </button>
                    <button type="button" class="btn btn-outline-success" onclick="setCommonAmount(500)">
                        ₱500
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    function calculateChange() {
        const totalAmount = {{ $totalAmount }};
        const cashReceived = parseFloat(document.getElementById('cash_received').value) || 0;
        const change = cashReceived - totalAmount;
        
        document.getElementById('change').value = '₱' + change.toFixed(2);
        
        // Enable/disable complete button
        const completeBtn = document.getElementById('completeBtn');
        if (change >= 0) {
            completeBtn.disabled = false;
            document.getElementById('change').classList.remove('is-invalid');
            document.getElementById('change').classList.add('is-valid');
        } else {
            completeBtn.disabled = true;
            document.getElementById('change').classList.remove('is-valid');
            document.getElementById('change').classList.add('is-invalid');
        }
    }

    function setExactAmount() {
        document.getElementById('cash_received').value = {{ $totalAmount }};
        calculateChange();
    }

    function setCommonAmount(amount) {
        const currentCash = parseFloat(document.getElementById('cash_received').value) || 0;
        document.getElementById('cash_received').value = currentCash + amount;
        calculateChange();
    }

    // Auto-focus on cash received input
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('cash_received').focus();
        calculateChange();
    });

    // Prevent form submission if change is negative
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        const change = parseFloat(document.getElementById('change').value.replace('₱', '')) || 0;
        if (change < 0) {
            e.preventDefault();
            alert('Please enter sufficient cash received amount.');
            document.getElementById('cash_received').focus();
        }
    });
</script>

<style>
    .is-valid {
        border-color: #198754;
        background-color: #f8fff8;
    }
    .is-invalid {
        border-color: #dc3545;
        background-color: #fff8f8;
    }
</style>
@endsection
@endsection