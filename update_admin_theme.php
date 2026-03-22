<?php
// Script to update all admin panel files with the violet theme
echo "<h1>TummyTreat Admin Theme Updater</h1>";

// List of admin files to update
$files = [
    'admin_orders.php',
    'admin_users.php',
    'admin_messages.php',
    'admin_categories.php',
    'admin_settings.php',
    'admin_view_order.php',
    'admin_dashboard.php',
    'admin_menu.php',
    'admin_feedback.php'
];

// Function to update a file's theme
function update_theme($file_path) {
    if (!file_exists($file_path)) {
        echo "<p style='color:red'>Error: File not found - $file_path</p>";
        return false;
    }

    $content = file_get_contents($file_path);
    
    // Check if the admin_theme.css is already linked
    if (strpos($content, 'admin_theme.css') !== false) {
        echo "<p>$file_path already has theme - skipping</p>";
        return true;
    }

    // Add the admin_theme.css stylesheet link
    $content = preg_replace(
        '/<link rel="stylesheet" href="https:\/\/cdn\.jsdelivr\.net\/npm\/bootstrap-icons@1\.8\.1\/font\/bootstrap-icons\.css">/',
        '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">'."\n    ".'<link rel="stylesheet" href="admin_theme.css">',
        $content
    );

    // Remove the sidebar styles (they're in the external CSS now)
    $content = preg_replace(
        '/\s*<style>\s*\.sidebar[^<]*\.admin-header[^<]*<\/style>/s',
        "\n    <style>\n        /* Additional page-specific styles */\n    </style>\n",
        $content
    );

    // Update the sidebar icon spacing
    $content = preg_replace(
        '/<i class="bi bi-([^"]+)"><\/i>/',
        '<i class="bi bi-$1 me-2"></i>',
        $content
    );

    // Update the admin header
    $content = preg_replace(
        '/<div class="admin-header">\s*<h2>([^<]+)<\/h2>/',
        '<div class="admin-header d-flex justify-content-between align-items-center">' . "\n            " . '<h2 class="m-0">$1</h2>',
        $content
    );

    // Update sidebar header spacing
    $content = preg_replace(
        '/<h3 class="text-center mb-4">/',
        '<h3 class="text-center mb-5">',
        $content
    );

    // Save the updated content
    if (file_put_contents($file_path, $content)) {
        echo "<p style='color:green'>Updated theme for $file_path</p>";
        return true;
    } else {
        echo "<p style='color:red'>Error: Could not write to file - $file_path</p>";
        return false;
    }
}

// Update each file
$success_count = 0;
foreach ($files as $file) {
    if (update_theme($file)) {
        $success_count++;
    }
}

echo "<h2>Theme Update Summary</h2>";
echo "<p>Updated $success_count of " . count($files) . " files</p>";
echo "<p><a href='admin_dashboard.php'>Return to Admin Dashboard</a></p>";
?> 