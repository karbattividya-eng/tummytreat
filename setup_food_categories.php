<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tummytreat2";

echo "<h2>Setting up food categories</h2>";

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<p style='color:red'>Connection failed: " . $conn->connect_error . "</p>");
}
echo "<p style='color:green'>✅ Connected to database successfully</p>";

// Check if categories table exists
$tableExists = $conn->query("SHOW TABLES LIKE 'categories'");
if ($tableExists->num_rows == 0) {
    echo "<p style='color:red'>❌ Categories table does not exist. Please run setup_admin_tables.php first.</p>";
    exit;
}
echo "<p style='color:green'>✅ Categories table exists</p>";

// Define the food categories from the website
$food_categories = [
    [
        'name' => 'Breakfast',
        'description' => 'Morning meals including sandwiches, pancakes, upama, idli, and more.',
        'image' => 'assets/images/breakfast4.png'
    ],
    [
        'name' => 'Lunch',
        'description' => 'Midday meals including beef sliders, momo chowilla, vegetarian wraps, and more.',
        'image' => 'assets/images/lunch8.png'
    ],
    [
        'name' => 'Dinner',
        'description' => 'Evening meals including pav bhaji, matar paneer, jira rice, and more.',
        'image' => 'assets/images/dinner2.png'
    ],
    [
        'name' => 'Popular',
        'description' => 'Most ordered items from our menu.',
        'image' => ''
    ],
    [
        'name' => 'Healthy',
        'description' => 'Nutritious options for health-conscious customers.',
        'image' => ''
    ],
    [
        'name' => 'Special Offers',
        'description' => 'Limited time dishes with special pricing.',
        'image' => ''
    ],
    [
        'name' => 'Appetizers',
        'description' => 'Starters and snacks to begin your meal.',
        'image' => ''
    ],
    [
        'name' => 'Desserts',
        'description' => 'Sweet treats to end your meal on a high note.',
        'image' => ''
    ],
    [
        'name' => 'Beverages',
        'description' => 'Refreshing drinks to complement your food.',
        'image' => ''
    ]
];

// Check if image column exists, add it if it doesn't
$columnCheck = $conn->query("SHOW COLUMNS FROM categories LIKE 'image'");
if ($columnCheck->num_rows == 0) {
    echo "<p style='color:orange'>⚠️ Adding image column to categories table...</p>";
    $addColumn = $conn->query("ALTER TABLE categories ADD COLUMN image VARCHAR(255)");
    if ($addColumn) {
        echo "<p style='color:green'>✅ Added image column to categories table</p>";
    } else {
        echo "<p style='color:red'>❌ Failed to add image column: " . $conn->error . "</p>";
    }
}

// Insert or update categories
$stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
$insert_stmt = $conn->prepare("INSERT INTO categories (name, description, image) VALUES (?, ?, ?)");
$update_stmt = $conn->prepare("UPDATE categories SET description = ?, image = ? WHERE name = ?");

if (!$stmt || !$insert_stmt || !$update_stmt) {
    echo "<p style='color:red'>❌ Prepare statement failed: " . $conn->error . "</p>";
    exit;
}

$added = 0;
$updated = 0;
$errors = 0;

echo "<h3>Processing categories:</h3>";
echo "<ul>";

foreach ($food_categories as $category) {
    $stmt->bind_param("s", $category['name']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Category exists, update it
        $update_stmt->bind_param("sss", $category['description'], $category['image'], $category['name']);
        if ($update_stmt->execute()) {
            echo "<li style='color:blue'>⟳ Updated category: <strong>{$category['name']}</strong></li>";
            $updated++;
        } else {
            echo "<li style='color:red'>❌ Failed to update category '{$category['name']}': " . $conn->error . "</li>";
            $errors++;
        }
    } else {
        // Category doesn't exist, insert it
        $insert_stmt->bind_param("sss", $category['name'], $category['description'], $category['image']);
        if ($insert_stmt->execute()) {
            echo "<li style='color:green'>✅ Added new category: <strong>{$category['name']}</strong></li>";
            $added++;
        } else {
            echo "<li style='color:red'>❌ Failed to add category '{$category['name']}': " . $conn->error . "</li>";
            $errors++;
        }
    }
}

echo "</ul>";

$stmt->close();
$insert_stmt->close();
$update_stmt->close();

// Get total categories count
$result = $conn->query("SELECT COUNT(*) as total FROM categories");
$total_categories = $result->fetch_assoc()['total'];

echo "<h3>Summary:</h3>";
echo "<p>Total categories in database: <strong>$total_categories</strong></p>";
echo "<p>Categories added: <strong>$added</strong></p>";
echo "<p>Categories updated: <strong>$updated</strong></p>";
echo "<p>Errors: <strong>$errors</strong></p>";

if ($errors == 0) {
    echo "<p style='color:green'>✅ Category setup completed successfully!</p>";
} else {
    echo "<p style='color:orange'>⚠️ Category setup completed with errors. Please check the details above.</p>";
}

echo "<p>You can now <a href='admin_dashboard.php'>view the updated categories in the admin dashboard</a>.</p>";

$conn->close();
?> 