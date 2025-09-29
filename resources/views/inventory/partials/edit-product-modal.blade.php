<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" id="editProductForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_product_name" class="form-label">Product Name *</label>
                                <input type="text" class="form-control" id="edit_product_name" name="product_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_brand" class="form-label">Brand *</label>
                                <input type="text" class="form-control" id="edit_brand" name="brand" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_price" class="form-label">Price (₱) *</label>
                        <input type="number" step="0.01" class="form-control" id="edit_price" name="price" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_current_stock_kilos" class="form-label">Current Stock (Kilos)</label>
                                <input type="number" step="0.1" class="form-control" id="edit_current_stock_kilos" name="current_stock_kilos" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_current_stock_pieces" class="form-label">Current Stock (Pieces)</label>
                                <input type="number" class="form-control" id="edit_current_stock_pieces" name="current_stock_pieces" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_critical_level_sacks" class="form-label">Critical Level (Sacks) *</label>
                                <input type="number" class="form-control" id="edit_critical_level_sacks" name="critical_level_sacks" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_critical_level_pieces" class="form-label">Critical Level (Pieces) *</label>
                                <input type="number" class="form-control" id="edit_critical_level_pieces" name="critical_level_pieces" min="1" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1">
                            <label class="form-check-label" for="edit_is_active">Product is active</label>
                        </div>
                        <small class="text-muted">Inactive products won't be available for sales.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>