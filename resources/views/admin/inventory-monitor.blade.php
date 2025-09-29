@extends('layouts.app')

@section('title', 'Inventory Monitor')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Inventory Monitor</h1>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">All Products Inventory</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="inventoryTable">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Brand</th>
                                <th>Price</th>
                                <th>Stock (Sacks)</th>
                                <th>Stock (Pieces)</th>
                                <th>Critical Level</th>
                                <th>Status</th>
                                <th>Last Updated</th>
                            </tr>
                        </thead>
                        <tbody>
    @foreach($products as $product)
    <tr class="{{ $product->is_critical ? 'table-warning' : '' }}">
        <td>{{ $product->product_name }}</td>
        <td>{{ $product->brand }}</td>
        <td>₱{{ number_format($product->price, 2) }}</td>
        <td class="{{ $product->current_stock_sacks > 0 && $product->current_stock_sacks <= $product->critical_level_sacks ? 'text-danger fw-bold' : '' }}">
            {{ $product->current_stock_sacks }}
            @if($product->current_stock_sacks > 0 && $product->current_stock_sacks <= $product->critical_level_sacks)
                <i class="bi bi-exclamation-triangle text-danger"></i>
            @endif
        </td>
        <td class="{{ $product->current_stock_pieces > 0 && $product->current_stock_pieces <= $product->critical_level_pieces ? 'text-danger fw-bold' : '' }}">
            {{ $product->current_stock_pieces }}
            @if($product->current_stock_pieces > 0 && $product->current_stock_pieces <= $product->critical_level_pieces)
                <i class="bi bi-exclamation-triangle text-danger"></i>
            @endif
        </td>
        <td>
            <small>Sacks: {{ $product->critical_level_sacks }}, Pieces: {{ $product->critical_level_pieces }}</small>
        </td>
        <td>
            @if($product->is_active)
                @if($product->is_critical)
                    <span class="badge bg-warning">Critical</span>
                    <br><small>
                        @foreach($product->critical_units as $unit)
                            Low {{ $unit }}
                        @endforeach
                    </small>
                @else
                    <span class="badge bg-success">Normal</span>
                @endif
            @else
                <span class="badge bg-secondary">Inactive</span>
            @endif
        </td>
        <td>{{ $product->updated_at ? \Carbon\Carbon::parse($product->updated_at)->format('M d, Y H:i') : 'N/A' }}</td>
    </tr>
    @endforeach
</tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Critical Stock Alerts -->
@if($criticalProducts->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="bi bi-exclamation-triangle"></i> Critical Stock Alerts
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Brand</th>
                                <th>Current Stock (Sacks)</th>
                                <th>Current Stock (Pieces)</th>
                                <th>Critical Level (Sacks)</th>
                                <th>Critical Level (Pieces)</th>
                            </tr>
                        </thead>
                        <tbody>
    @foreach($products as $product)
    <tr class="{{ $product->is_critical ? 'table-warning' : '' }}">
        <td>{{ $product->product_name }}</td>
        <td>{{ $product->brand }}</td>
        <td>₱{{ number_format($product->price, 2) }}</td>
        <td class="{{ $product->current_stock_sacks <= $product->critical_level_sacks ? 'text-danger fw-bold' : '' }}">
            {{ $product->current_stock_sacks }}
        </td>
        <td class="{{ $product->current_stock_pieces <= $product->critical_level_pieces ? 'text-danger fw-bold' : '' }}">
            {{ $product->current_stock_pieces }}
        </td>
        <td>
            <small>Sacks: {{ $product->critical_level_sacks }}, Pieces: {{ $product->critical_level_pieces }}</small>
        </td>
        <td>
            @if($product->is_active)
                @if($product->is_critical)
                    <span class="badge bg-warning">Critical</span>
                @else
                    <span class="badge bg-success">Normal</span>
                @endif
            @else
                <span class="badge bg-secondary">Inactive</span>
            @endif
        </td>
        <td>{{ $product->updated_at->format('M d, Y H:i') }}</td>
    </tr>
    @endforeach
</tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@section('scripts')
<script>
    $(document).ready(function() {
        $('#inventoryTable').DataTable({
            "order": [[0, "asc"]]
        });
    });
</script>
@endsection
@endsection