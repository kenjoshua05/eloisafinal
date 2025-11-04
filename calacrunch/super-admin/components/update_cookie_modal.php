<div id="updateModal" class="dialog-overlay">
  <div class="dialog-content">
    <!-- Header -->
    <div class="dialog-header">
      <h2 class="dialog-title">Update Cookie</h2>
      <p class="dialog-description">Make changes to your cookie here. Click save when you're done.</p>
    </div>

    <!-- Form Content -->
    <form method="POST" action="update_cookie.php" enctype="multipart/form-data" class="dialog-form">
      <input type="hidden" name="id" id="update_id">

      <div class="form-group">
        <label for="update_name" class="form-label">Name</label>
        <input type="text" name="name" id="update_name" class="form-input" required>
      </div>

      <div class="form-group">
        <label for="update_description" class="form-label">Description</label>
        <textarea name="description" id="update_description" class="form-textarea" rows="3" required></textarea>
      </div>

   <!-- Price and Stocks Side by Side -->
      <div class="form-row">
        <div class="form-group half">
          <label for="update_price" class="form-label">Price (₱)</label>
          <input type="number" name="price" id="update_price" class="form-input" step="0.01" required>
        </div>

        <div class="form-group half">
          <label for="update_stocks" class="form-label">Stocks</label>
          <input type="number" name="stocks" id="update_stocks" class="form-input" min="0" required>
        </div>
      </div>
      <div class="form-group">
        <label for="update_image" class="form-label">Image</label>
        <input type="file" name="image" id="update_image" class="form-file" accept="image/*">
        <p class="form-hint">Leave empty to keep the current image</p>
      </div>

      <!-- Footer -->
      <div class="dialog-footer">
        <button type="button" class="btn btn-outline" onclick="closeUpdateModal()">Cancel</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</div>