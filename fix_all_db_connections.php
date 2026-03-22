<?php
// Database Connection Fixer Utility
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>TummyTreat Database Connection Fixer</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        h1, h2, h3 {
            color: #6200ea;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .warning {
            color: #ffc107;
            font-weight: bold;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
        }
        .panel {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        pre {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            overflow: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #dee2e6;
        }
        th {
            background-color: #f8f9fa;
        }
        button, .btn {
            background: #6200ea;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
        }
        button:hover, .btn:hover {
            background: #7c4dff;
        }
    </style>
</head>
<body>
    <h1>TummyTreat Database Connection Fixer</h1>";

// Function to recursively scan directories
function scanDirectory($dir, &$results = array()) {
    $files = scandir($dir);
    
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $path = $dir . '/' . $file;
        
        if (is_dir($path)) {
            scanDirectory($path, $results);
        } else if (pathinfo($path, PATHINFO_EXTENSION) === 'php') {
            $results[] = $path;
        }
    }
    
    return $results;
}

// Function to check and fix database connections in a file
function fixDatabaseConnections($filePath, $dryRun = true) {
    if (!file_exists($filePath)) {
        return [
            'status' => 'error',
            'message' => 'File not found: ' . $filePath
        ];
    }
    
    // Read file content
    $content = file_get_contents($filePath);
    $originalContent = $content;
    $modified = false;
    
    // Check for various database connection patterns and variables
    $dbNamePatterns = [
        '/(["|\'])food_delivery(["|\'])/i' => '$1tummytreat2$2',
        '/(["|\'])Food_Delivery(["|\'])/i' => '$1tummytreat2$2',
        '/\bdefine\s*\(\s*["|\']DB_NAME["|\'],\s*["|\']food_delivery["|\']/' => 'define(\'DB_NAME\', \'tummytreat2\'',
        '/\$dbname\s*=\s*["|\']food_delivery["|\']/' => '$dbname = "tummytreat2"',
        '/mysqli_connect\(\s*["|\']localhost["|\'],\s*["|\']root["|\'],\s*["|\'][\w]*["|\'],\s*["|\']food_delivery["|\']/' => 'mysqli_connect("localhost", "root", "", "tummytreat2"',
        '/new\s+mysqli\s*\(\s*["|\']localhost["|\'],\s*["|\']root["|\'],\s*["|\'][\w]*["|\'],\s*["|\']food_delivery["|\']/' => 'new mysqli("localhost", "root", "", "tummytreat2"',
        '/new\s+mysqli\s*\(\s*["|\']localhost["|\'],\s*["|\']root["|\'],\s*["|\'][\w]*["|\'],\s*["|\']Food_Delivery["|\']/' => 'new mysqli("localhost", "root", "", "tummytreat2"'
    ];
    
    // Apply replacements
    foreach ($dbNamePatterns as $pattern => $replacement) {
        $newContent = preg_replace($pattern, $replacement, $content);
        if ($newContent !== $content) {
            $modified = true;
            $content = $newContent;
        }
    }
    
    // If not a dry run and changes were made, save the file
    if (!$dryRun && $modified) {
        file_put_contents($filePath, $content);
        return [
            'status' => 'success',
            'message' => 'File updated: ' . $filePath,
            'modified' => true
        ];
    }
    
    return [
        'status' => 'info',
        'message' => $modified ? 'File would be updated: ' . $filePath : 'No changes needed: ' . $filePath,
        'modified' => $modified
    ];
}

// Scan operation mode
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'scan';
$startPath = __DIR__;
$results = [];

if ($mode === 'scan') {
    echo "<div class='panel'>";
    echo "<h2>Scanning for PHP Files with Database Connections</h2>";
    
    // Get all PHP files in the directory
    $phpFiles = scanDirectory($startPath);
    
    echo "<p>Found " . count($phpFiles) . " PHP files to check.</p>";
    
    // Check each file for database connections
    $filesToFix = [];
    
    foreach ($phpFiles as $file) {
        $result = fixDatabaseConnections($file, true);
        
        if ($result['modified']) {
            $filesToFix[] = $file;
            $relPath = str_replace($startPath . '/', '', $file);
            $results[] = [
                'file' => $relPath,
                'result' => $result
            ];
        }
    }
    
    // Display results
    if (empty($filesToFix)) {
        echo "<p class='success'>✅ No files need database connection updates.</p>";
    } else {
        echo "<p class='warning'>⚠️ Found " . count($filesToFix) . " files with outdated database connections.</p>";
        
        echo "<table>";
        echo "<tr><th>File</th><th>Status</th></tr>";
        
        foreach ($results as $result) {
            $statusClass = $result['result']['status'] == 'success' ? 'success' : 
                           ($result['result']['status'] == 'error' ? 'error' : 'warning');
            
            echo "<tr>";
            echo "<td>" . $result['file'] . "</td>";
            echo "<td class='" . $statusClass . "'>" . $result['result']['message'] . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        echo "<p>Do you want to update these files to use 'tummytreat2' as the database name?</p>";
        echo "<a href='?mode=fix' class='btn' onclick='return confirm(\"Are you sure you want to update all these files?\")'>Fix All Files</a>";
        echo "<a href='db_fix_instructions.html' class='btn'>Back to Instructions</a>";
    }
    
    echo "</div>";
} else if ($mode === 'fix') {
    echo "<div class='panel'>";
    echo "<h2>Fixing Database Connections</h2>";
    
    // Get all PHP files in the directory
    $phpFiles = scanDirectory($startPath);
    
    // Try to fix each file
    $fixedCount = 0;
    $errorCount = 0;
    
    foreach ($phpFiles as $file) {
        $result = fixDatabaseConnections($file, false);
        $relPath = str_replace($startPath . '/', '', $file);
        
        $results[] = [
            'file' => $relPath,
            'result' => $result
        ];
        
        if ($result['status'] === 'success') {
            $fixedCount++;
        } else if ($result['status'] === 'error') {
            $errorCount++;
        }
    }
    
    // Display results
    echo "<p>Completed database connection updates.</p>";
    echo "<p class='success'>✅ Fixed connections in " . $fixedCount . " files.</p>";
    
    if ($errorCount > 0) {
        echo "<p class='error'>❌ Encountered errors in " . $errorCount . " files.</p>";
    }
    
    echo "<table>";
    echo "<tr><th>File</th><th>Status</th></tr>";
    
    foreach ($results as $result) {
        if ($result['result']['modified'] || $result['result']['status'] === 'error') {
            $statusClass = $result['result']['status'] == 'success' ? 'success' : 
                          ($result['result']['status'] == 'error' ? 'error' : 'warning');
            
            echo "<tr>";
            echo "<td>" . $result['file'] . "</td>";
            echo "<td class='" . $statusClass . "'>" . $result['result']['message'] . "</td>";
            echo "</tr>";
        }
    }
    
    echo "</table>";
    
    echo "<p>Next steps:</p>";
    echo "<ol>";
    echo "<li>Run the <a href='master_setup.php'>master_setup.php</a> script to create all necessary tables.</li>";
    echo "<li>Test your application forms with the <a href='debug_application_form.php'>debug_application_form.php</a> script.</li>";
    echo "</ol>";
    
    echo "<a href='db_fix_instructions.html' class='btn'>Back to Instructions</a>";
    
    echo "</div>";
}

echo "</body></html>";
?> 