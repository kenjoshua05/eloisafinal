<!-- Update Order Modal -->
<div id="updateOrderModal" class="dialog-overlay">
  <div class="dialog-content">
    <!-- Header -->
    <div class="dialog-header">
      <h2 class="dialog-title">Update Order Status</h2>
      <p class="dialog-description">Change the status of this order</p>
    </div>

    <!-- Form Content -->
    <form method="POST" id="updateStatusForm" class="dialog-form">
      <input type="hidden" name="order_id" id="updateOrderIdInput">
      <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
      <input type="hidden" name="page" value="<?= $page ?>">

      <!-- Compact Order Info -->
      <div class="form-group">
        <div class="order-info-compact">
          <div id="updateOrderProduct" class="order-product-display"></div>
          <div class="order-details-inline">
            <div class="order-info-item">
              <span class="order-info-label">Order ID:</span>
              <span class="order-info-value" id="updateOrderId"></span>
            </div>
            <div class="order-info-item">
              <span class="order-info-label">Customer:</span>
              <span class="order-info-value" id="updateCustomerName"></span>
            </div>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Order Status</label>
        <div class="status-radio-group">
          <label class="status-radio-option" data-status="pending">
            <input type="radio" name="status" value="pending" id="status-pending">
            <span class="status-radio-card">
              <span class="status-indicator"></span>
              <span class="status-label">Pending</span>
            </span>
          </label>

          <label class="status-radio-option" data-status="confirmed">
            <input type="radio" name="status" value="confirmed" id="status-confirmed">
            <span class="status-radio-card">
              <span class="status-indicator"></span>
              <span class="status-label">Confirmed</span>
            </span>
          </label>

          <label class="status-radio-option" data-status="delivered">
            <input type="radio" name="status" value="delivered" id="status-delivered">
            <span class="status-radio-card">
              <span class="status-indicator"></span>
              <span class="status-label">Delivered</span>
            </span>
          </label>

          <label class="status-radio-option" data-status="cancelled">
            <input type="radio" name="status" value="cancelled" id="status-cancelled">
            <span class="status-radio-card">
              <span class="status-indicator"></span>
              <span class="status-label">Cancelled</span>
            </span>
          </label>
        </div>
      </div>

      <!-- Footer -->
      <div class="dialog-footer">
        <button type="button" class="btn btn-outline" onclick="closeUpdateModal()">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="submitUpdateForm()">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<style>
/* Compact order info layout */
.order-info-compact {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.4);
}

/* Order product display styling */
.order-product-display {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-shrink: 0;
}

.order-product-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
}

.order-product-details {
    flex: 1;
    min-width: 0;
}

.order-product-name {
    font-weight: 600;
    font-size: 1rem;
    color: #1a202c;
    margin-bottom: 0.25rem;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.order-product-price {
    font-size: 1.125rem;
    font-weight: 700;
    color: #667eea;
}

.order-details-inline {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    flex: 1;
}

.order-info-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.order-info-label {
    font-weight: 600;
    color: #4a5568;
    font-size: 0.875rem;
}

.order-info-value {
    font-weight: 500;
    color: #1a202c;
    font-size: 0.875rem;
}

.no-image {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(0, 0, 0, 0.05);
    border-radius: 8px;
    color: #a0aec0;
    flex-shrink: 0;
}

/* Modern Radio Button Status Selector */
.status-radio-group {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.75rem;
}

.status-radio-option {
    cursor: pointer;
    position: relative;
}

.status-radio-option input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.status-radio-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 0.75rem;
    border: 2px solid #e2e8f0;
    border-radius: 0.5rem;
    background: white;
    transition: all 0.2s ease;
}

.status-radio-option:hover .status-radio-card {
    border-color: #cbd5e1;
    background: #f8fafc;
}

.status-indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    transition: all 0.2s ease;
}

.status-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: #64748b;
    transition: color 0.2s ease;
}

/* Pending Status (Yellow/Amber) */
.status-radio-option[data-status="pending"] .status-indicator {
    background-color: #fbbf24;
}

.status-radio-option[data-status="pending"] input:checked ~ .status-radio-card {
    border-color: #f59e0b;
    background: #fffbeb;
}

.status-radio-option[data-status="pending"] input:checked ~ .status-radio-card .status-indicator {
    box-shadow: 0 0 0 4px #fef3c7;
}

.status-radio-option[data-status="pending"] input:checked ~ .status-radio-card .status-label {
    color: #d97706;
    font-weight: 600;
}

/* Confirmed Status (Blue) */
.status-radio-option[data-status="confirmed"] .status-indicator {
    background-color: #3b82f6;
}

.status-radio-option[data-status="confirmed"] input:checked ~ .status-radio-card {
    border-color: #2563eb;
    background: #eff6ff;
}

.status-radio-option[data-status="confirmed"] input:checked ~ .status-radio-card .status-indicator {
    box-shadow: 0 0 0 4px #dbeafe;
}

.status-radio-option[data-status="confirmed"] input:checked ~ .status-radio-card .status-label {
    color: #1d4ed8;
    font-weight: 600;
}

/* Delivered Status (Green) */
.status-radio-option[data-status="delivered"] .status-indicator {
    background-color: #10b981;
}

.status-radio-option[data-status="delivered"] input:checked ~ .status-radio-card {
    border-color: #059669;
    background: #f0fdf4;
}

.status-radio-option[data-status="delivered"] input:checked ~ .status-radio-card .status-indicator {
    box-shadow: 0 0 0 4px #d1fae5;
}

.status-radio-option[data-status="delivered"] input:checked ~ .status-radio-card .status-label {
    color: #047857;
    font-weight: 600;
}

/* Cancelled Status (Red) */
.status-radio-option[data-status="cancelled"] .status-indicator {
    background-color: #ef4444;
}

.status-radio-option[data-status="cancelled"] input:checked ~ .status-radio-card {
    border-color: #dc2626;
    background: #fef2f2;
}

.status-radio-option[data-status="cancelled"] input:checked ~ .status-radio-card .status-indicator {
    box-shadow: 0 0 0 4px #fecaca;
}

.status-radio-option[data-status="cancelled"] input:checked ~ .status-radio-card .status-label {
    color: #b91c1c;
    font-weight: 600;
}

/* Responsive Design */
@media (max-width: 768px) {
    .status-radio-group {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .status-radio-group {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Update Modal Functions
function openUpdateModal(order) {
    const modal = document.getElementById('updateOrderModal');
    
    // Populate product display
    const productHtml = order.product_image 
        ? `<img src="../${order.product_image}" alt="${order.product_name}" class="order-product-image">`
        : `<div class="no-image">
             <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
               <circle cx="9" cy="9" r="2"/>
               <path d="M21 15l-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
             </svg>
           </div>`;
    
    document.getElementById('updateOrderProduct').innerHTML = `
        ${productHtml}
        <div class="order-product-details">
            <div class="order-product-name">${order.product_name}</div>
            <div class="order-product-price">₱${parseFloat(order.price).toLocaleString('en-PH', {minimumFractionDigits: 2})}</div>
        </div>
    `;
    
    // Populate form fields
    document.getElementById('updateOrderId').textContent = '#' + order.id;
    document.getElementById('updateCustomerName').textContent = order.customer_name;
    document.getElementById('updateOrderIdInput').value = order.id;
    
    // Set the selected status radio button
    const statusRadio = document.getElementById('status-' + order.status);
    if (statusRadio) {
        statusRadio.checked = true;
    }
    
    // Show modal
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeUpdateModal() {
    const modal = document.getElementById('updateOrderModal');
    modal.classList.remove('show');
    document.body.style.overflow = 'auto';
}

function submitUpdateForm() {
    document.getElementById('updateStatusForm').submit();
}

// Initialize modal events
document.addEventListener('DOMContentLoaded', function() {
    const updateModal = document.getElementById('updateOrderModal');
    
    if (updateModal) {
        // Close modal when clicking outside
        updateModal.addEventListener('click', function(e) {
            if (e.target === updateModal) {
                closeUpdateModal();
            }
        });
    }
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && updateModal && updateModal.classList.contains('show')) {
            closeUpdateModal();
        }
    });
});
</script>   