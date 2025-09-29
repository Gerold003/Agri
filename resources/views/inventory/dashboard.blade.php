@extends('layouts.app')

@section('title', 'Inventory Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Inventory Dashboard</h1>
    <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="bi bi-plus-circle"></i> Add Product
    </button>
</div>

<!-- Stock Overview -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Products</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProducts }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-box-seam fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Critical Stocks</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $criticalProducts }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            In Stock Items</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $inStockProducts }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Low Stock Items</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $lowStockProducts }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-exclamation-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- In the critical stock alerts section --}}
{{-- In the critical stock alerts section --}}
@if($criticalProducts > 0)
<div class="row">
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
                                <th>Critical Level</th>
                                <th>Critical Unit</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                @if($product->is_critical)
                                <tr class="critical-stock">
                                    <td>{{ $product->product_name }}</td>
                                    <td>{{ $product->brand }}</td>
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
                                        Sacks: {{ $product->critical_level_sacks }}, 
                                        Pieces: {{ $product->critical_level_pieces }}
                                    </td>
                                    <td>
                                        @foreach($product->critical_units as $unit)
                                            <span class="badge bg-danger">{{ ucfirst($unit) }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="reportCriticalLevel({{ $product->id }})">
                                            <i class="bi bi-megaphone"></i> Report to Admin
                                        </button>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#stockInModal" 
                                                onclick="setProductForStockIn({{ $product->id }})">
                                            <i class="bi bi-arrow-down-circle"></i> Add Stock
                                        </button>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Recent Stock Movements -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Recent Stock Movements</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Type</th>
                                <th>Sacks</th>
                                <th>Pieces</th>
                                <th>Kilos</th>
                                <th>Date</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTransactions as $transaction)
                            <tr>
                                <td>{{ $transaction->product->product_name }}</td>
                                <td>
                                    <span class="badge bg-{{ $transaction->type == 'stock-in' ? 'success' : ($transaction->type == 'stock-out' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td>{{ $transaction->quantity_sacks }}</td>
                                <td>{{ $transaction->quantity_pieces }}</td>
                                <td>{{ $transaction->quantity_kilos }}</td>
                                <td>{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                                <td>{{ $transaction->user->name }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('inventory.products.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="product_name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="product_name" name="product_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="brand" class="form-label">Brand</label>
                        <input type="text" class="form-control" id="brand" name="brand" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="current_stock_sacks" class="form-label">Initial Stock (Sacks)</label>
                                <input type="number" class="form-control" id="current_stock_sacks" name="current_stock_sacks" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="current_stock_pieces" class="form-label">Initial Stock (Pieces)</label>
                                <input type="number" class="form-control" id="current_stock_pieces" name="current_stock_pieces" value="0">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="critical_level_sacks" class="form-label">Critical Level (Sacks)</label>
                                <input type="number" class="form-control" id="critical_level_sacks" name="critical_level_sacks" value="2" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="critical_level_pieces" class="form-label">Critical Level (Pieces)</label>
                                <input type="number" class="form-control" id="critical_level_pieces" name="critical_level_pieces" value="10" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Stock In Modal -->
<div class="modal fade" id="stockInModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Stock In - Add Inventory</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('inventory.stock-in') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="stock_product_id" class="form-label">Product</label>
                        <select class="form-control" id="stock_product_id" name="product_id" required>
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }} - {{ $product->brand }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantity_sacks" class="form-label">Quantity (Sacks)</label>
                                <input type="number" class="form-control" id="quantity_sacks" name="quantity_sacks" value="0" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantity_pieces" class="form-label">Quantity (Pieces)</label>
                                <input type="number" class="form-control" id="quantity_pieces" name="quantity_pieces" value="0" min="0">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Add Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('inventory.partials.add-product-modal')
@include('inventory.partials.stock-in-modal')

@section('scripts')
<script>
    function reportCriticalLevel(productId) {
        if (confirm('Report this product as critical stock to admin?')) {
            fetch(`/inventory/report-critical/${productId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                alert('Critical level reported to admin!');
                location.reload();
            })
            .catch(error => {
                alert('Error reporting critical level');
            });
        }
    }

    function setProductForStockIn(productId) {
        document.getElementById('stock_product_id').value = productId;
    }
</script>
@endsection
@endsection