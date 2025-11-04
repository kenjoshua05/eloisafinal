<div id="addCookieModal" class="dialog-overlay">
  <div class="dialog-content">
    <!-- Header -->
    <div class="dialog-header">
      <h2 class="dialog-title">Add New Cookie</h2>
      <p class="dialog-description">Create a new cookie product for your store.</p>
    </div>

    <!-- Form Content -->
    <form method="POST" enctype="multipart/form-data" action="cookies.php" class="dialog-form">
      <input type="hidden" name="action" value="add">

      <div class="form-group">
        <label for="add_name" class="form-label">Cookie Name</label>
        <input type="text" name="name" id="add_name" class="form-input" placeholder="Enter cookie name" required>
      </div>

      <div class="form-group">
        <label for="add_description" class="form-label">Description</label>
        <textarea name="description" id="add_description" class="form-textarea" rows="3" placeholder="Describe your cookie" required></textarea>
      </div>

      <div class="form-group">
        <label for="add_price" class="form-label">Price (₱)</label>
        <input type="number" name="price" id="add_price" class="form-input" step="0.01" placeholder="0.00" required>
      </div>

      <div class="form-group">
        <label for="add_stocks" class="form-label">Stocks</label>
        <input type="number" name="stocks" id="add_stocks" class="form-input" min="0" placeholder="Enter available stocks" required>
      </div>


      <div class="form-group">
        <label for="add_image" class="form-label">Cookie Image</label>
        <input type="file" name="image" id="add_image" class="form-file" accept="image/*" required>
        <p class="form-hint">Upload a high-quality image of your cookie</p>
      </div>

      <!-- Footer -->
      <div class="dialog-footer">
        <button type="button" class="btn btn-outline" onclick="closeAddModal()">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Cookie</button>
      </div>
    </form>
  </div>
</div>

<script>
// Add Cookie Modal Functions
function openAddModal() {
    // Clear form values
    document.getElementById('add_name').value = '';
    document.getElementById('add_description').value = '';
    document.getElementById('add_price').value = '';
    document.getElementById('add_image').value = '';

    // Show modal with animation
    const modal = document.getElementById('addCookieModal');
    modal.classList.add('show');
    
    // Focus the first input after a small delay to ensure modal is visible
    setTimeout(() => {
        document.getElementById('add_name').focus();
    }, 100);
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeAddModal() {
    const modal = document.getElementById('addCookieModal');
    modal.classList.remove('show');
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

// Initialize add modal events when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const addModal = document.getElementById('addCookieModal');
    const addBtn = document.getElementById('openAddCookie');
    
    // Open modal when button is clicked
    if (addBtn) {
        addBtn.onclick = function(e) {
            e.preventDefault();
            openAddModal();
        };
    }
    
    if (addModal) {
        // Close modal when clicking outside
        addModal.addEventListener('click', function(e) {
            if (e.target === addModal) {
                closeAddModal();
            }
        });
    }
    
    // Close modal with Escape key (works for both modals)
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (addModal && addModal.classList.contains('show')) {
                closeAddModal();
            }
            const updateModal = document.getElementById('updateModal');
            if (updateModal && updateModal.classList.contains('show')) {
                closeUpdateModal();
            }
        }
    });
});
</script>