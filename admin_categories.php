<?php
require_once 'lib/functions.php';
require_once 'admin_auth.php';

// Define connectDB function if not available
if (!function_exists('connectDB')) {
    function connectDB() {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "tummytreat2";
        
        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);
        
        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        return $conn;
    }
}

// Check if admin is logged in
checkAdminAuth();

$conn = connectDB();

// Handle category deletion
if (isset($_POST['delete_category']) && isset($_POST['category_id'])) {
    // Get category image first to delete file if necessary
    $stmt = $conn->prepare("SELECT image FROM categories WHERE id = ?");
    $stmt->bind_param("i", $_POST['category_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    
    if ($result && $result->num_rows > 0) {
        $category = $result->fetch_assoc();
        // Delete image file if it exists (and is not an external URL)
        if (!empty($category['image']) && file_exists($category['image']) && strpos($category['image'], 'http') !== 0) {
            @unlink($category['image']);
        }
    }
    
    // Now delete the category
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $_POST['category_id']);
    $stmt->execute();
    $stmt->close();
}

// Function to handle image upload
function handleImageUpload($fileInput) {
    if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] == UPLOAD_ERR_NO_FILE) {
        return '';
    }
    
    $uploadDir = 'uploads/categories/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $file = $_FILES[$fileInput];
    $fileName = basename($file['name']);
    $targetFilePath = $uploadDir . time() . '_' . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
    
    // Validate file size (2MB max)
    if ($file['size'] > 2 * 1024 * 1024) {
        return false;
    }
    
    // Validate file extension
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array(strtolower($fileType), $allowedTypes)) {
        return false;
    }
    
    if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        return $targetFilePath;
    }
    
    return false;
}

// Handle category addition/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $uploadStatus = true;
    $imagePath = '';
    
    if (isset($_POST['category_id'])) {
        // Update existing category
        $categoryId = $_POST['category_id'];
        
        // Handle image upload if provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] != UPLOAD_ERR_NO_FILE) {
            $imagePath = handleImageUpload('image');
            if ($imagePath === false) {
                $uploadStatus = false;
            } else {
                // Delete old image if new one is uploaded
                $stmt = $conn->prepare("SELECT image FROM categories WHERE id = ?");
                $stmt->bind_param("i", $categoryId);
                $stmt->execute();
                $result = $stmt->get_result();
                $stmt->close();
                
                if ($result && $result->num_rows > 0) {
                    $category = $result->fetch_assoc();
                    if (!empty($category['image']) && file_exists($category['image']) && strpos($category['image'], 'http') !== 0) {
                        @unlink($category['image']);
                    }
                }
                
                // Update with new image
                $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ?, image = ? WHERE id = ?");
                $stmt->bind_param("sssi", $name, $description, $imagePath, $categoryId);
                $stmt->execute();
                $stmt->close();
            }
        } else {
            // Update without changing image
            $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
            $stmt->bind_param("ssi", $name, $description, $categoryId);
            $stmt->execute();
            $stmt->close();
        }
        
    } else {
        // Add new category
        $imagePath = handleImageUpload('image');
        if ($imagePath === false) {
            $uploadStatus = false;
        } else {
            $stmt = $conn->prepare("INSERT INTO categories (name, description, image) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $description, $imagePath);
            $stmt->execute();
            $stmt->close();
        }
    }
    
    if (!$uploadStatus) {
        $error = "Error uploading image. Please make sure it's a valid image file (JPG, PNG, GIF) and less than 2MB.";
    } else {
        // Redirect to avoid resubmission
        header("Location: admin_categories.php");
        exit;
    }
}

// Get categories with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total categories count
$total_result = $conn->query("SELECT COUNT(*) as total FROM categories");
if ($total_result === false) {
    die("Error getting total count: " . $conn->error);
}
$total_categories = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_categories / $limit);

// Get categories for current page with item count
$categories = $conn->query("
    SELECT c.*, COUNT(m.id) as item_count 
    FROM categories c 
    LEFT JOIN menu_items m ON c.id = m.category_id 
    GROUP BY c.id 
    ORDER BY c.id DESC 
    LIMIT $offset, $limit
");
if ($categories === false) {
    die("Error getting categories: " . $conn->error);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - TummyTreat Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="admin_theme.css">
    <style>
        :root {
            --primary-violet: #6a0dad;
            --primary-violet-dark: #5a0a92;
            --primary-violet-light: #8a2be2;
            --primary-violet-lighter: #9370db;
            --accent-color: #ff6b6b;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background-color: var(--primary-violet);
            padding-top: 20px;
            color: white;
            z-index: 1000;
        }
        .main-content {
            margin-left: 280px;
            padding: 30px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .sidebar-link {
            color: #fff;
            text-decoration: none;
            padding: 12px 25px;
            display: block;
            transition: all 0.3s;
            margin-bottom: 5px;
            font-size: 16px;
            border-radius: 5px;
            margin-left: 10px;
            margin-right: 10px;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background-color: var(--primary-violet-dark);
            color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .sidebar-link.active {
            background-color: var(--primary-violet-dark);
            border-left: 4px solid #fff;
        }
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .table > :not(caption) > * > * {
            padding: 15px;
        }
        .table th {
            font-weight: 600;
            color: #495057;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 8px;
        }
        .pagination {
            margin-top: 30px;
        }
        .page-link {
            padding: 10px 15px;
            margin: 0 5px;
            border-radius: 6px;
            color: var(--primary-violet);
        }
        .page-item.active .page-link {
            background-color: var(--primary-violet);
            border-color: var(--primary-violet);
        }
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 0 25px rgba(0,0,0,0.15);
        }
        .modal-header {
            border-bottom: 1px solid #eee;
            padding: 20px 25px;
        }
        .modal-body {
            padding: 25px;
        }
        .modal-footer {
            border-top: 1px solid #eee;
            padding: 20px 25px;
        }
        .form-control {
            padding: 12px;
            border-radius: 8px;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
        }
        .btn-primary {
            background-color: var(--primary-violet);
            border-color: var(--primary-violet);
        }
        .btn-primary:hover {
            background-color: var(--primary-violet-dark);
            border-color: var(--primary-violet-dark);
        }
        .btn-outline-primary {
            border-color: var(--primary-violet);
            color: var(--primary-violet);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-violet);
            border-color: var(--primary-violet);
            color: white;
        }
        .bg-primary {
            background-color: var(--primary-violet) !important;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3 class="text-center mb-5">TummyTreat Admin</h3>
        <nav>
            <a href="admin_dashboard.php" class="sidebar-link">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="admin_orders.php" class="sidebar-link">
                <i class="bi bi-cart me-2"></i> Orders
            </a>
            <a href="admin_users.php" class="sidebar-link">
                <i class="bi bi-people me-2"></i> Users
            </a>
            <a href="admin_categories.php" class="sidebar-link active">
                <i class="bi bi-tags me-2"></i> Categories
            </a>
            <a href="admin_messages.php" class="sidebar-link">
                <i class="bi bi-envelope me-2"></i> Messages
            </a>
            <a href="admin_settings.php" class="sidebar-link">
                <i class="bi bi-gear me-2"></i> Settings
            </a>
            <a href="admin_logout.php" class="sidebar-link">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h2 class="m-0">Manage Categories</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="bi bi-plus-circle me-2"></i> Add New Category
            </button>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Items Count</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($categories && $categories->num_rows > 0): ?>
                            <?php while($category = $categories->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $category['id']; ?></td>
                                    <td>
                                        <?php if (!empty($category['image'])): ?>
                                            <img src="<?php echo htmlspecialchars($category['image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($category['name']); ?>" 
                                                 style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
                                        <?php else: ?>
                                            <div style="width: 70px; height: 70px; background-color: #e9ecef; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-image fs-3"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($category['name']); ?></td>
                                    <td>
                                        <div style="max-width: 300px;">
                                            <?php echo htmlspecialchars($category['description']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary rounded-pill py-2 px-3">
                                            <?php echo $category['item_count']; ?> items
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-primary edit-category" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editCategoryModal"
                                                    data-id="<?php echo $category['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($category['name']); ?>"
                                                    data-description="<?php echo htmlspecialchars($category['description']); ?>"
                                                    data-image="<?php echo htmlspecialchars($category['image']); ?>">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                            <?php if ($category['item_count'] == 0): ?>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                                    <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                                    <button type="submit" name="delete_category" class="btn btn-danger">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">No categories found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="d-flex justify-content-center">
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page-1; ?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page+1; ?>" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="name" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-4">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4"></textarea>
                            <div class="form-text">Provide a brief description of this category.</div>
                        </div>
                        <div class="mb-4">
                            <label for="image" class="form-label">Category Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text mt-2">Recommended size: 300x300px. Max file size: 2MB.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="submit" class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" id="edit_category_id" name="category_id">
                        <div class="mb-4">
                            <label for="edit_name" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="mb-4">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="4"></textarea>
                            <div class="form-text">Provide a brief description of this category.</div>
                        </div>
                        <div class="mb-4">
                            <label for="edit_image" class="form-label">Category Image</label>
                            <div id="current_image_container" class="mb-3 p-3 border rounded" style="display: none;">
                                <p class="mb-2 fw-bold">Current image:</p>
                                <img id="current_image" src="" alt="Current category image" style="max-width: 100%; max-height: 200px; border-radius: 8px;">
                            </div>
                            <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
                            <div class="form-text mt-2">Leave empty to keep current image. Recommended size: 300x300px.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="submit" class="btn btn-primary">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Edit category modal population
        document.querySelectorAll('.edit-category').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const description = this.getAttribute('data-description');
                const image = this.getAttribute('data-image');
                
                document.getElementById('edit_category_id').value = id;
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_description').value = description;
                
                const imageContainer = document.getElementById('current_image_container');
                const currentImage = document.getElementById('current_image');
                
                if (image && image !== '') {
                    currentImage.src = image;
                    imageContainer.style.display = 'block';
                } else {
                    imageContainer.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html> 