<?php
require_once 'config.php';
require_once 'helpers.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requireAdmin();

$conn = getDBConnection();
$error_message = "";
$success_message = "";

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verifyCSRFToken($_POST['csrf_token'])) {
        $error_message = "Invalid request. Please try again.";
    } else {
        try {
            $action = $_POST['action'];
            
            if ($action === 'add') {
                $name = sanitizeInput($_POST['name']);
                $description = sanitizeInput($_POST['description']);
                $parent_id = !empty($_POST['parent_id']) ? intval($_POST['parent_id']) : null;
                
                if (empty($name)) {
                    throw new Exception("Category name is required.");
                }
                
                $stmt = $conn->prepare("INSERT INTO categories (name, description, parent_id) VALUES (?, ?, ?)");
                $stmt->bind_param("ssi", $name, $description, $parent_id);
                
                if ($stmt->execute()) {
                    $success_message = "Category added successfully!";
                } else {
                    throw new Exception("Error adding category.");
                }
            }
            
            elseif ($action === 'edit') {
                $id = intval($_POST['category_id']);
                $name = sanitizeInput($_POST['name']);
                $description = sanitizeInput($_POST['description']);
                $parent_id = !empty($_POST['parent_id']) ? intval($_POST['parent_id']) : null;
                $is_active = isset($_POST['is_active']) ? 1 : 0;
                
                if (empty($name)) {
                    throw new Exception("Category name is required.");
                }
                
                $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ?, parent_id = ?, is_active = ? WHERE id = ?");
                $stmt->bind_param("ssiii", $name, $description, $parent_id, $is_active, $id);
                
                if ($stmt->execute()) {
                    $success_message = "Category updated successfully!";
                } else {
                    throw new Exception("Error updating category.");
                }
            }
            
            elseif ($action === 'delete') {
                $id = intval($_POST['category_id']);
                
                // Check if category has products
                $check = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
                $check->bind_param("i", $id);
                $check->execute();
                $result = $check->get_result()->fetch_assoc();
                
                if ($result['count'] > 0) {
                    throw new Exception("Cannot delete category. It contains " . $result['count'] . " products.");
                }
                
                $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $success_message = "Category deleted successfully!";
                } else {
                    throw new Exception("Error deleting category.");
                }
            }
            
        } catch (Exception $e) {
            $error_message = $e->getMessage();
        }
    }
}

// Get all categories with product count
$categories = $conn->query("
    SELECT c.*, 
           COUNT(p.id) as product_count,
           parent.name as parent_name
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    LEFT JOIN categories parent ON c.parent_id = parent.id
    GROUP BY c.id 
    ORDER BY c.parent_id, c.name
")->fetch_all(MYSQLI_ASSOC);

$page_title = "Categories";
$show_breadcrumb = true;

$additional_js = '
<script>
function editCategory(id, name, description, parentId, isActive) {
    document.getElementById("editCategoryId").value = id;
    document.getElementById("editCategoryName").value = name;
    document.getElementById("editCategoryDescription").value = description;
    document.getElementById("editCategoryParent").value = parentId || "";
    document.getElementById("editCategoryActive").checked = isActive == 1;
    
    new bootstrap.Modal(document.getElementById("editCategoryModal")).show();
}

function deleteCategory(id, name) {
    if (confirm("Are you sure you want to delete the category: " + name + "?")) {
        document.getElementById("deleteCategoryId").value = id;
        document.getElementById("deleteCategoryForm").submit();
    }
}
</script>';

$content = '
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Categories Management</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="fas fa-plus me-2"></i>Add Category
    </button>
</div>

' . (!empty($error_message) ? '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>' . htmlspecialchars($error_message) . '</div>' : '') . '
' . (!empty($success_message) ? '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>' . htmlspecialchars($success_message) . '</div>' : '') . '

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Parent Category</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>';

foreach ($categories as $category) {
    $content .= '<tr>
        <td>' . $category['id'] . '</td>
        <td>
            <div class="fw-bold">' . htmlspecialchars($category['name']) . '</div>
            ' . (!empty($category['description']) ? '<small class="text-muted">' . htmlspecialchars($category['description']) . '</small>' : '') . '
        </td>
        <td>' . ($category['parent_name'] ? htmlspecialchars($category['parent_name']) : '-') . '</td>
        <td><span class="badge bg-info">' . $category['product_count'] . '</span></td>
        <td>
            <span class="badge bg-' . ($category['is_active'] ? 'success' : 'secondary') . '">
                ' . ($category['is_active'] ? 'Active' : 'Inactive') . '
            </span>
        </td>
        <td>' . date('M j, Y', strtotime($category['created_at'])) . '</td>
        <td>
            <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                    onclick="editCategory(' . $category['id'] . ', \'' . htmlspecialchars($category['name'], ENT_QUOTES) . '\', \'' . htmlspecialchars($category['description'], ENT_QUOTES) . '\', ' . ($category['parent_id'] ?? 'null') . ', ' . $category['is_active'] . ')">
                <i class="fas fa-edit"></i>
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger" 
                    onclick="deleteCategory(' . $category['id'] . ', \'' . htmlspecialchars($category['name'], ENT_QUOTES) . '\')">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>';
}

$content .= '
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Parent Category</label>
                        <select name="parent_id" class="form-select">
                            <option value="">No Parent (Top Level)</option>';
                            
foreach ($categories as $cat) {
    if (!$cat['parent_id']) { // Only show top-level categories as parent options
        $content .= '<option value="' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</option>';
    }
}

$content .= '
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="category_id" id="editCategoryId">
                    
                    <div class="mb-3">
                        <label class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editCategoryName" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="editCategoryDescription" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Parent Category</label>
                        <select name="parent_id" id="editCategoryParent" class="form-select">
                            <option value="">No Parent (Top Level)</option>';
                            
foreach ($categories as $cat) {
    if (!$cat['parent_id']) {
        $content .= '<option value="' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</option>';
    }
}

$content .= '
                        </select>
                    </div>
                    
                    <div class="form-check">
                        <input type="checkbox" name="is_active" id="editCategoryActive" class="form-check-input" value="1">
                        <label class="form-check-label" for="editCategoryActive">
                            Active
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Category Form -->
<form method="POST" id="deleteCategoryForm" style="display: none;">
    <input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="category_id" id="deleteCategoryId">
</form>';

include 'layout.php';
?>
