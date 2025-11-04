<!-- View Order Modal -->
<div id="viewOrderModal" class="dialog-overlay">
  <div class="dialog-content compact-modal">
    <div class="dialog-header">
      <h2 class="dialog-title"><i class="fas fa-receipt"></i> Order Details</h2>
    </div>

    <div class="dialog-body">
        <div id="viewOrderProduct" class="order-product-display"></div>
        
        <div class="order-detail-grid">
            <div class="form-group">
                <label class="form-label"><i class="fas fa-hashtag"></i> Order ID</label>
                <div class="order-detail-value" id="viewOrderId"></div>
            </div>
            <div class="form-group">
                <label class="form-label"><i class="fas fa-info-circle"></i> Status</label>
                <div class="order-detail-value" id="viewOrderStatus"></div>
            </div>
            <div class="form-group">
                <label class="form-label"><i class="fas fa-calendar"></i> Order Date</label>
                <div class="order-detail-value" id="viewOrderDate"></div>
            </div>
            
            <div class="form-group">
                <label class="form-label"><i class="fas fa-user"></i> Customer</label>
                <div class="order-detail-value" id="viewCustomerName"></div>
            </div>
            <div class="form-group">
                <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
                <div class="order-detail-value" id="viewCustomerEmail"></div>
            </div>
            <div class="form-group">
                <label class="form-label"><i class="fas fa-mobile-alt"></i> Mobile</label>
                <div class="order-detail-value" id="viewCustomerMobile"></div>
            </div>
            
            <div class="form-group">
                <label class="form-label"><i class="fas fa-boxes"></i> Quantity</label>
                <div class="order-detail-value" id="viewQuantity"></div>
            </div>
            <div class="form-group">
                <label class="form-label" ><i class="fas fa-peso-sign"></i> Total Price</label>
                <div class="order-detail-value"style="color:green;" id="viewTotalPrice"></div>
            </div>
            <div class="form-group">
                <label class="form-label"><i class="fas fa-map-marker-alt"></i> Address</label>
                <div class="address-display" id="viewAddress"></div>
            </div>
        </div>
    </div>

    <div class="dialog-footer">
      <button type="button" class="btn btn-outline" onclick="closeViewModal()">
         Close
      </button>
      <button type="button" class="btn btn-primary" onclick="viewToUpdateModal()">
        <i class="fas fa-edit"></i> Update Order
      </button>
    </div>
  </div>
</div>

<style>
/* Font Awesome CDN */
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');

/* Compact Modal */
.compact-modal {
    max-width: 700px;
}

.dialog-header {
    padding: 0.875rem 1rem;
    border-bottom: 1px solid rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.dialog-title {
    font-size: 1.125rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.dialog-title i {
    color: #6366f1;
}



.dialog-body {
    padding: 0.875rem 1rem;
}

.order-detail-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.625rem;
}

.form-group {
    min-width: 0;
}

.form-label {
    font-size: 0.6875rem;
    font-weight: 600;
    color: #666;
    margin-bottom: 0.25rem;
    display: flex;
    align-items: center;
    gap: 0.375rem;
    text-transform: uppercase;
    letter-spacing: 0.02em;
}

.form-label i {
    font-size: 0.75rem;
    color: #999;
}

.order-detail-value {
    font-size: 0.8125rem;
    color: #1a1a1a;
    padding: 0.375rem 0.5rem;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 5px;
    min-height: 1.875rem;
    display: flex;
    align-items: center;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.order-product-display {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.625rem;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 8px;
    margin-bottom: 0.875rem;
}

.order-product-image {
    width: 50px;
    height: 50px;
    border-radius: 5px;
    object-fit: cover;
    flex-shrink: 0;
}

.order-product-details {
    flex: 1;
    min-width: 0;
}

.order-product-name {
    font-size: 0.9375rem;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 0.125rem;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.order-product-price {
    font-size: 0.75rem;
    color: #666;
    font-weight: 500;
}

.address-display {
    padding: 0.375rem 0.5rem;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 5px;
    font-size: 0.75rem;
    line-height: 1.4;
    color: #1a1a1a;
    min-height: 1.875rem;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.6875rem;
    font-weight: 600;
    text-transform: uppercase;
}

.dialog-footer {
    padding: 0.75rem 1rem;
    gap: 0.5rem;
    border-top: 1px solid rgba(0,0,0,0.08);
    display: flex;
    justify-content: flex-end;
}

.btn {
    padding: 0.5rem 1rem;
    font-size: 0.8125rem;
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
}

.btn i {
    font-size: 0.75rem;
}

/* Responsive for smaller screens */
@media (max-width: 768px) {
    .order-detail-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .order-detail-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// View Modal Functions
function openViewModal(order) {
    const modal = document.getElementById('viewOrderModal');
    
    // Populate product display
    const productHtml = order.product_image 
        ? `<img src="../${order.product_image}" alt="${order.product_name}" class="order-product-image">`
        : `<div class="no-image" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.05); border-radius: 5px; flex-shrink: 0;">
             <i class="fas fa-image" style="color: #999; font-size: 1.25rem;"></i>
           </div>`;
    
    document.getElementById('viewOrderProduct').innerHTML = `
        ${productHtml}
        <div class="order-product-details">
            <div class="order-product-name">${order.product_name}</div>
            <div class="order-product-price">₱${parseFloat(order.price).toLocaleString('en-PH', {minimumFractionDigits: 2})}</div>
        </div>
    `;
    
    // Populate order details
    document.getElementById('viewOrderId').textContent = '#' + order.id;
    
    const statusBadgeHtml = `<span class="status-badge ${order.status}">${order.status.charAt(0).toUpperCase() + order.status.slice(1)}</span>`;
    document.getElementById('viewOrderStatus').innerHTML = statusBadgeHtml;
    
    document.getElementById('viewCustomerName').textContent = order.customer_name;
    document.getElementById('viewCustomerEmail').textContent = order.email;
    document.getElementById('viewCustomerMobile').textContent = order.mobile;
    document.getElementById('viewQuantity').textContent = order.quantity;
    document.getElementById('viewTotalPrice').textContent = '₱' + parseFloat(order.total_price).toLocaleString('en-PH', {minimumFractionDigits: 2});
    
    const orderDate = new Date(order.created_at);
    document.getElementById('viewOrderDate').textContent = orderDate.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    
    document.getElementById('viewAddress').innerHTML = order.address.replace(/\n/g, '<br>');
    
    // Store order data for potential update
    modal.dataset.orderData = JSON.stringify(order);
    
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeViewModal() {
    const modal = document.getElementById('viewOrderModal');
    modal.classList.remove('show');
    document.body.style.overflow = 'auto';
}

function viewToUpdateModal() {
    const viewModal = document.getElementById('viewOrderModal');
    const orderData = JSON.parse(viewModal.dataset.orderData);
    closeViewModal();
    setTimeout(() => openUpdateModal(orderData), 300);
}

// Close modal on outside click or ESC key
document.addEventListener('DOMContentLoaded', function() {
    const viewModal = document.getElementById('viewOrderModal');
    
    if (viewModal) {
        viewModal.addEventListener('click', function(e) {
            if (e.target === viewModal) closeViewModal();
        });
    }
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && viewModal.classList.contains('show')) {
            closeViewModal();
        }
    });
});
</script>