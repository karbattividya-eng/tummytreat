<?php
require_once 'functions.php';
require_once 'admin_auth.php';

// Check if admin is logged in
checkAdminAuth();

$conn = connectDB();

// Handle feedback deletion
if (isset($_POST['delete_feedback']) && isset($_POST['feedback_id'])) {
    $stmt = $conn->prepare("DELETE FROM feedback WHERE id = ?");
    $stmt->bind_param("i", $_POST['feedback_id']);
    $stmt->execute();
    $stmt->close();
}

// Get feedback with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total feedback count
$total_result = $conn->query("SELECT COUNT(*) as total FROM feedback");
$total_feedback = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_feedback / $limit);

// Get feedback for current page
$feedback = $conn->query("
    SELECT f.*, r.full_name as user_name 
    FROM feedback f 
    LEFT JOIN registration r ON f.user_id = r.id 
    ORDER BY f.created_at DESC 
    LIMIT $offset, $limit
");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Feedback - TummyTreat Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="admin_theme.css">
    <style>
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .rating {
            color: #ffc107;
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
            <a href="admin_categories.php" class="sidebar-link">
                <i class="bi bi-tags me-2"></i> Categories
            </a>
            <a href="admin_messages.php" class="sidebar-link">
                <i class="bi bi-envelope me-2"></i> Messages
            </a>
            <a href="admin_menu.php" class="sidebar-link">
                <i class="bi bi-menu-button-wide me-2"></i> Menu Items
            </a>
            <a href="admin_feedback.php" class="sidebar-link active">
                <i class="bi bi-chat-dots me-2"></i> Feedback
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
        <div class="admin-header">
            <h2>Manage Feedback</h2>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($feedback && $feedback->num_rows > 0): ?>
                            <?php while($item = $feedback->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $item['id']; ?></td>
                                    <td><?php echo htmlspecialchars($item['user_name'] ?? 'Anonymous'); ?></td>
                                    <td>
                                        <div class="rating">
                                            <?php
                                            $rating = (int)$item['rating'];
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($i <= $rating) {
                                                    echo '<i class="bi bi-star-fill"></i>';
                                                } else {
                                                    echo '<i class="bi bi-star"></i>';
                                                }
                                            }
                                            ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($item['comment']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($item['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this feedback?');">
                                            <input type="hidden" name="feedback_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" name="delete_feedback" class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No feedback found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="d-flex justify-content-center mt-4">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 