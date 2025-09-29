function reportCriticalLevel(productId) {
    if (confirm('Report this product as critical stock to admin?')) {
        fetch(`/inventory/report-critical/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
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

