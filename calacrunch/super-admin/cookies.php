<?php
require "auth_middleware.php";
require '../db.php';

// Handle upload (Add New Cookie)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image']) && isset($_POST['action']) && $_POST['action'] === 'add') {
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $originalName = basename($_FILES['image']['name']);
    $safeName = preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $originalName);
    $fileName = time() . '_' . $safeName;
    $uploadFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
        $imagePath = 'super-admin/uploads/' . $fileName;

       $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stocks, image) VALUES (?, ?, ?, ?, ?)");
       $stmt->execute([
            $_POST['name'],
            $_POST['description'],
            $_POST['price'],
            $_POST['stocks'],
            $imagePath
        ]);


        header('Location: ' . $_SERVER['PHP_SELF'] . '?status=success');
        exit;
    } else {
        header('Location: ' . $_SERVER['PHP_SELF'] . '?status=error');
        exit;
    }
}

// Show status message from redirect
$statusMessage = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') $statusMessage = '✅ Cookie uploaded successfully!';
    if ($_GET['status'] === 'error')   $statusMessage = '⚠️ Error uploading the file.';
    if ($_GET['status'] === 'updated') $statusMessage = '✏️ Cookie updated successfully!';
    if ($_GET['status'] === 'deleted') $statusMessage = '🗑️ Cookie deleted successfully!';
}

// Fetch products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Set page-specific variables
$page_title = "Cookies Management";

// Start output buffering to capture page content
ob_start();
?>

<div class="cookies-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Manage Cookies</h1>
            <p class="page-description">Easily add new cookie products, update existing details, and efficiently 
                manage your entire cookie collection to keep your offerings fresh, organized, and up to date.</p>
        </div>
        <div class="header-actions">
            <button id="openAddCookie" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14m-7-7h14"/>
                </svg>
                Add New Cookie
            </button>
        </div>
    </div>

    <!-- Status Message -->
    <?php if ($statusMessage): ?>
        <div class="status-message <?= strpos($statusMessage, '✅') !== false ? 'success' : (strpos($statusMessage, '⚠️') !== false ? 'error' : '') ?>">
            <div class="status-icon">
                <?php if (strpos($statusMessage, '✅') !== false): ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22,4 12,14.01 9,11.01"/>
                    </svg>
                <?php elseif (strpos($statusMessage, '⚠️') !== false): ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                        <path d="M12 9v4"/>
                        <path d="m12 17 .01 0"/>
                    </svg>
                <?php else: ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 16v-4"/>
                        <path d="m12 8 .01 0"/>
                    </svg>
                <?php endif; ?>
            </div>
            <span><?= htmlspecialchars($statusMessage) ?></span>
        </div>
    <?php endif; ?>

    <!-- Cookies Table -->
    <?php if (!empty($products)): ?>
       <div class="table-container">
            <div class="scroll-area">
                <div class="scroll-content">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price (₱)</th>
                            <th>Stocks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $cookie): ?>
                            <tr>
                                <td class="table-id"><?= $cookie['id'] ?></td>
                                <td class="table-image">
                                    <?php if (!empty($cookie['image'])): ?>
                                        <div class="product-image">
                                            <img src="../<?= htmlspecialchars($cookie['image']) ?>" alt="<?= htmlspecialchars($cookie['name']) ?>">
                                        </div>
                                    <?php else: ?>
                                        <div class="no-image">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                                <circle cx="9" cy="9" r="2"/>
                                                <path d="M21 15l-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                                            </svg>
                                            <span>No image</span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="table-name"><?= htmlspecialchars($cookie['name']) ?></td>
                                <td class="table-description">
                                    <div class="description-text">
                                        <?= htmlspecialchars($cookie['description']) ?>
                                    </div>
                                </td>
                                <td class="table-price">₱<?= number_format($cookie['price'], 2) ?></td>
                                <td class="table-stocks"><?= htmlspecialchars($cookie['stocks']) ?></td>
                              <td class="table-actions">
                            <div class="action-buttons">
                                <button 
                                class="btn btn-secondary btn-sm"
                                data-id="<?= htmlspecialchars($cookie['id']) ?>"
                                data-name="<?= htmlspecialchars($cookie['name'], ENT_QUOTES) ?>"
                                data-description="<?= htmlspecialchars($cookie['description'], ENT_QUOTES) ?>"
                                data-price="<?= htmlspecialchars($cookie['price']) ?>"
                                data-stocks="<?= htmlspecialchars($cookie['stocks']) ?>"
                                onclick="handleUpdateClick(this)"
                                title="Update cookie"
                                >
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                                Update
                                </button>

                                <button 
                                class="btn btn-danger btn-sm" 
                                onclick="openDeleteAlert('<?= $cookie['id'] ?>', '<?= htmlspecialchars($cookie['name'], ENT_QUOTES) ?>')" 
                                title="Delete cookie"
                                >
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="3,6 5,6 21,6"/>
                                    <path d="m19,6v14a2,2 0 0,1-2,2H7a2,2 0 0,1-2-2V6m3,0V4a2,2 0 0,1,2-2h4a2,2 0 0,1,2,2v2"/>
                                    <line x1="10" y1="11" x2="10" y2="17"/>
                                    <line x1="14" y1="11" x2="14" y2="17"/>
                                </svg>
                                Delete
                                </button>
                            </div>
                            </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                        <circle cx="12" cy="12" r="10"/>
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v4"/>
                        <path d="M12 18v4"/>
                        <path d="M4.93 4.93l2.83 2.83"/>
                        <path d="M16.24 16.24l2.83 2.83"/>
                        <path d="M2 12h4"/>
                        <path d="M18 12h4"/>
                        <path d="M4.93 19.07l2.83-2.83"/>
                        <path d="M16.24 7.76l2.83-2.83"/>
                    </svg>
                </div>
                <h3>No cookies yet</h3>
                <p>Get started by adding your first cookie product</p>
                <button onclick="openAddModal()" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14m-7-7h14"/>
                    </svg>
                    Add Your First Cookie
                </button>
            </div>
        <?php endif; ?>
    </div>

<!-- Add Cookie Modal -->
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

     <!-- Price and Stocks Side by Side -->
    <div class="form-row">
    <div class="form-group half">
        <label for="add_price" class="form-label">Price</label>
        <div class="input-with-prefix">
        <input type="number" name="price" id="add_price" class="form-input with-prefix" step="0.01" placeholder="₱ 0.00" required>
        </div>
    </div>

    <div class="form-group half">
        <label for="add_stocks" class="form-label">Stocks</label>
        <input type="number" name="stocks" id="add_stocks" class="form-input" min="0" placeholder="Enter available stocks" required>
    </div>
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

<!-- Include Modals -->
<?php include './components/update_cookie_modal.php'; ?>
<?php include './components/delete_alert_modal.php'; ?>

<script>
// Update Modal Functions
// Update Modal Functions
function openUpdateModal(id, name, description, price, stocks) {
    // Set form values
    document.getElementById('update_id').value = id;
    document.getElementById('update_name').value = name;
    document.getElementById('update_description').value = description;
    document.getElementById('update_price').value = price;
    document.getElementById('update_stocks').value = stocks; // ✅ Added this line

    // Show modal with animation
    const modal = document.getElementById('updateModal');
    modal.classList.add('show');
    
    // Focus the first input after a small delay to ensure modal is visible
    setTimeout(() => {
        document.getElementById('update_name').focus();
    }, 100);
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function handleUpdateClick(button) {
    openUpdateModal(
        button.dataset.id,
        button.dataset.name,
        button.dataset.description,
        button.dataset.price,
        button.dataset.stocks // ✅ Added this too
    );
}


function closeUpdateModal() {
    const modal = document.getElementById('updateModal');
    modal.classList.remove('show');
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

// Delete Alert Functions
let deleteItemId = null;

function openDeleteAlert(id, name) {
    deleteItemId = id;
    document.getElementById('deleteItemId').value = id;
    document.getElementById('deleteItemName').textContent = name;
    
    const modal = document.getElementById('deleteAlertModal');
    modal.classList.add('show');
    
    // Focus the cancel button for accessibility
    setTimeout(() => {
        modal.querySelector('.btn-outline').focus();
    }, 100);
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeDeleteAlert() {
    const modal = document.getElementById('deleteAlertModal');
    modal.classList.remove('show');
    deleteItemId = null;
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

function confirmDelete() {
    if (deleteItemId) {
        document.getElementById('deleteForm').submit();
    }
}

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

// Initialize modals when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const addModal = document.getElementById('addCookieModal');
    const updateModal = document.getElementById('updateModal');
    const deleteModal = document.getElementById('deleteAlertModal');
    const addBtn = document.getElementById('openAddCookie');
    
    // Open add modal when button is clicked
    if (addBtn) {
        addBtn.onclick = function(e) {
            e.preventDefault();
            openAddModal();
        };
    }
    
    // Close modals when clicking outside
    if (addModal) {
        addModal.addEventListener('click', function(e) {
            if (e.target === addModal) {
                closeAddModal();
            }
        });
    }
    
    if (updateModal) {
        updateModal.addEventListener('click', function(e) {
            if (e.target === updateModal) {
                closeUpdateModal();
            }
        });
    }
    
    if (deleteModal) {
        deleteModal.addEventListener('click', function(e) {
            if (e.target === deleteModal) {
                closeDeleteAlert();
            }
        });
    }
    
    // Close modals with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (addModal && addModal.classList.contains('show')) {
                closeAddModal();
            }
            if (updateModal && updateModal.classList.contains('show')) {
                closeUpdateModal();
            }
            if (deleteModal && deleteModal.classList.contains('show')) {
                closeDeleteAlert();
            }
        }
    });
});
</script>

<?php
// Capture the page content
$content = ob_get_clean();

// Include the master layout
include './components/layout.php';
?>