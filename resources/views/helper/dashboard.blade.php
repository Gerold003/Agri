@extends('layouts.app')

@section('title', 'Helper Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Helper Dashboard</h1>
    <div>
        
        @if(isset($currentOrder) && $currentOrder && $currentOrder->items->count() > 0)
        <!-- Removed the duplicate Send to Cashier button -->
        @endif
    </div>
</div>

<!-- Current Order -->
@if(isset($currentOrder) && $currentOrder && $currentOrder->items->count() > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-cart-check"></i> Current Order ({{ $currentOrder->order_number }})
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Unit</th>
                                <th>Quantity</th>

                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($currentOrder->items as $item)
                            <tr>
                                <td>{{ $item->product->product_name }} - {{ $item->product->brand }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">{{ ucfirst($item->unit) }}</span>
                                </td>
                                <td>{{ $item->quantity }}</td>

                                <td>
                                    <form method="POST" action="{{ route('helper.remove-order-item', $item->id) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this item from order?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <button type="button" class="btn btn-success" onclick="submitOrder({{ $currentOrder->id }})">
                        <i class="bi bi-send"></i> Send to Cashier
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<!-- No Current Order Message -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info">
            <h5><i class="bi bi-info-circle"></i> No Active Order</h5>
            <p class="mb-0">You don't have any active order. Click "Prepare Order" to start preparing products for the cashier.</p>
        </div>
    </div>
</div>
@endif

<!-- Available Products -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Available Products</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="productsTable">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Brand</th>
                                <th>Stock (Sacks)</th>
                                <th>Stock (Pieces)</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
    @foreach($products as $product)
    <tr class="{{ $product->is_critical ? 'table-warning' : '' }}">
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
            @if($product->is_active)
                @if($product->is_critical)
                    <span class="badge bg-warning">Low Stock</span>
                    <br><small>
                        @foreach($product->critical_units as $unit)
                            Low {{ $unit }}
                        @endforeach
                    </small>
                @else
                    <span class="badge bg-success">In Stock</span>
                @endif
            @else
                <span class="badge bg-secondary">Out of Stock</span>
            @endif
        </td>
        <td>
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" 
                    data-bs-target="#prepareOrderModal" 
                    onclick="setProductForOrder({{ $product->id }}, '{{ $product->product_name }} - {{ $product->brand }}')">
                <i class="bi bi-cart-plus"></i> Add to Order
            </button>
        </td>
    </tr>
    @endforeach
</tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Prepare Order Modal -->
<div class="modal fade" id="prepareOrderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Prepare Order Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('helper.prepare-order') }}" id="orderForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="order_product_id" class="form-label">Product</label>
                        <select class="form-control" id="order_product_id" name="product_id" required onchange="updateStockInfo()">
                            <option value="">Select Product</option>
                            @foreach($products->where('is_active', true) as $product)
                            <option value="{{ $product->id }}" 
                                    data-sacks="{{ $product->current_stock_sacks }}"
                                    data-pieces="{{ $product->current_stock_pieces }}">
                                {{ $product->product_name }} - {{ $product->brand }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="unit" class="form-label">Unit</label>
                        <select class="form-control" id="unit" name="unit" required onchange="updateStockInfo()">
                            <option value="">Select Unit</option>
                            <option value="sack">Sack</option>
                            <option value="kilo">Kilo</option>
                            <option value="piece">Piece</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" step="0.01" class="form-control" id="quantity" name="quantity" required min="0.1">
                    </div>
                    
                    <div class="alert alert-info" id="stockInfo">
                        Please select a product and unit to see available stock.
                    </div>
                    
                  
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary-custom" id="addToOrderBtn">Send to Cashier</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
    $(document).ready(function() {
        $('#productsTable').DataTable({
            "order": [[0, "asc"]]
        });
    });

    function setProductForOrder(productId, productName) {
        document.getElementById('order_product_id').value = productId;
        updateStockInfo();
    }

    function updateStockInfo() {
        const productSelect = document.getElementById('order_product_id');
        const unitSelect = document.getElementById('unit');
        const stockInfo = document.getElementById('stockInfo');
        const quantityInput = document.getElementById('quantity');
        
        if (productSelect.value && unitSelect.value) {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const sacks = parseInt(selectedOption.getAttribute('data-sacks'));
            const pieces = parseInt(selectedOption.getAttribute('data-pieces'));
            const unit = unitSelect.value;
            
            let availableStock = 0;
            let message = '';
        
            
            switch(unit) {
                case 'sack':
                    availableStock = sacks;
                    message = `Available: ${sacks} sacks`;
                    
                    break;
                case 'kilo':
                    // Assuming 1 sack = 50 kilos
                    availableStock = sacks * 50;
                    message = `Available: ${availableStock} kilos (${sacks} sacks)`;
                   
                    break;
                case 'piece':
                    availableStock = pieces;
                    message = `Available: ${pieces} pieces`;
                 
                    break;
            }
            
            stockInfo.innerHTML = message;
            if (availableStock > 0) {
                stockInfo.className = 'alert alert-success';
            } else {
                stockInfo.className = 'alert alert-danger';
                stockInfo.innerHTML += ' - OUT OF STOCK';
            }
            
            // Set price and max quantity
            quantityInput.setAttribute('max', availableStock);
            
        } else {
            stockInfo.innerHTML = 'Please select a product and unit to see available stock.';
            stockInfo.className = 'alert alert-info';
            quantityInput.value = '';
        }
    }

    function sendToCashier() {
        if (confirm('Send this order to cashier for processing?')) {
            // In a complete implementation, you would update the order status here
            // For now, we'll just show a message
            alert('Order sent to cashier! The cashier can now process the transaction.');
            // You can add AJAX call here to update order status to 'ready'
            // fetch(`/helper/order/${orderId}/send-to-cashier`, { method: 'POST', ... })
        }
    }
</script>
@endsection
@endsection
