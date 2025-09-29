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
                                <label for="quantity_kilos" class="form-label">Quantity (Kilos)</label>
                                <input type="number" class="form-control" id="quantity_kilos" name="quantity_kilos" value="0" min="0" step="0.1">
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