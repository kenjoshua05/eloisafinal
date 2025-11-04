<!-- Delete Alert Dialog -->
<div id="deleteAlertModal" class="dialog-overlay">
  <div class="alert-dialog-content">
    <!-- Header -->
    <div class="alert-dialog-header">
      <div class="alert-dialog-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 9V13M12 17.02L12.01 16.99M22 12C22 17.523 17.523 22 12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2C17.523 2 22 6.477 22 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="alert-dialog-text">
        <h2 class="alert-dialog-title">Are you absolutely sure?</h2>
        <p class="alert-dialog-description">
          This action cannot be undone. This will permanently delete the cookie "<span id="deleteItemName"></span>" and remove it from our database.
        </p>
      </div>
    </div>

    <!-- Footer -->
    <div class="alert-dialog-footer">
      <button type="button" class="btn btn-outline" onclick="closeDeleteAlert()">Cancel</button>
      <button type="button" class="btn btn-destructive" onclick="confirmDelete()">Delete Cookie</button>
    </div>
  </div>
</div>

<!-- Hidden form for actual deletion -->
<form id="deleteForm" method="POST" action="delete_cookie.php" style="display: none;">
  <input type="hidden" name="id" id="deleteItemId">
</form>