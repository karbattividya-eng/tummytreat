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

// Create database connection
$db = new db_functions();
$conn = $db->con;

// Handle message deletion
if (isset($_POST['delete_message']) && isset($_POST['message_id'])) {
    $message_id = (int)$_POST['message_id'];
    if ($db->delete_message($message_id)) {
        header("Location: admin_messages.php?deleted=1");
        exit;
    }
}

// Handle marking messages as read
if (isset($_POST['mark_read']) && isset($_POST['message_id'])) {
    $message_id = (int)$_POST['message_id'];
    if ($db->mark_message_as_read($message_id)) {
        header("Location: admin_messages.php?marked=1");
        exit;
    }
}

// Handle viewing a message in detail
$view_message = null;
if (isset($_GET['view']) && is_numeric($_GET['view'])) {
    $message_id = (int)$_GET['view'];
    
    // Get the specific message
    $sql = "SELECT * FROM contact_us WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $message_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $view_message = $result->fetch_assoc();
        
        // Mark as read if not already
        if (!$view_message['is_read']) {
            $db->mark_message_as_read($message_id);
            $view_message['is_read'] = 1;
        }
    }
    $stmt->close();
}

// Get messages with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total messages count
$total_result = $conn->query("SELECT COUNT(*) as total FROM contact_us");
$total_messages = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_messages / $limit);

// Get messages for the current page
$messages_query = "SELECT * FROM contact_us ORDER BY date DESC, time DESC LIMIT ?, ?";
$stmt = $conn->prepare($messages_query);
$stmt->bind_param("ii", $offset, $limit);
$stmt->execute();
$messages = $stmt->get_result();
$stmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Messages - TummyTreat Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="admin_theme.css">
    <style>
        /* Message-specific styles */
        .message-unread {
            font-weight: bold;
            background-color: rgba(142, 68, 173, 0.1);
        }
        .message-preview {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: inline-block;
        }
        .message-view {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .message-header {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .message-content {
            padding: 15px 0;
            white-space: pre-line;
        }
        .message-meta {
            color: #6c757d;
            font-size: 0.9rem;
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
            <a href="admin_messages.php" class="sidebar-link active">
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
            <h2 class="m-0">Customer Messages</h2>
            <a href="admin_messages.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </a>
        </div>

        <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 1): ?>
            <div class="alert alert-success mb-4">
                Message deleted successfully.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['marked']) && $_GET['marked'] == 1): ?>
            <div class="alert alert-success mb-4">
                Message marked as read.
            </div>
        <?php endif; ?>

        <?php if ($view_message): ?>
            <!-- Message Detail View -->
            <div class="message-view">
                <div class="message-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3><?php echo htmlspecialchars($view_message['full_name']); ?></h3>
                        <div class="message-meta">
                            <span><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($view_message['mobile_no']); ?></span>
                            <span class="ms-3"><i class="bi bi-calendar3"></i> <?php echo date('M d, Y', strtotime($view_message['date'])); ?> at <?php echo date('h:i A', strtotime($view_message['time'])); ?></span>
                        </div>
                    </div>
                    <div class="d-flex">
                        <a href="admin_messages.php" class="btn btn-outline-secondary me-2">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');">
                            <input type="hidden" name="message_id" value="<?php echo $view_message['id']; ?>">
                            <button type="submit" name="delete_message" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="message-address mb-3">
                    <strong>Address:</strong><br>
                    <?php echo nl2br(htmlspecialchars($view_message['address'])); ?>
                </div>
                
                <div class="message-content">
                    <h5>Message:</h5>
                    <div class="p-3 bg-light rounded">
                        <?php echo nl2br(htmlspecialchars($view_message['msg'])); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($messages && $messages->num_rows > 0): ?>
                            <?php while($message = $messages->fetch_assoc()): ?>
                                <tr class="<?php echo !$message['is_read'] ? 'message-unread' : ''; ?>">
                                    <td><?php echo $message['id']; ?></td>
                                    <td><?php echo htmlspecialchars($message['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($message['mobile_no']); ?></td>
                                    <td>
                                        <span class="message-preview"><?php echo htmlspecialchars($message['msg']); ?></span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($message['date'])); ?></td>
                                    <td>
                                        <?php if ($message['is_read']): ?>
                                            <span class="badge bg-secondary">Read</span>
                                        <?php else: ?>
                                            <span class="badge bg-primary">New</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="?view=<?php echo $message['id']; ?>" class="btn btn-sm btn-primary">
                                                View
                                            </a>
                                            <?php if (!$message['is_read']): ?>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                                    <button type="submit" name="mark_read" class="btn btn-sm btn-success">
                                                        Mark Read
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                                <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                                <button type="submit" name="delete_message" class="btn btn-sm btn-danger">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No messages found</td>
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