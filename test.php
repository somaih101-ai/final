<?php
echo "<h1>Debug Info</h1>";

// Show current directory
echo "<h3>Current directory: " . __DIR__ . "</h3>";

// List all files
echo "<h3>Files in this directory:</h3>";
$files = scandir(__DIR__);
echo "<ul>";
foreach($files as $file) {
    if($file != "." && $file != "..") {
        echo "<li>$file</li>";
    }
}
echo "</ul>";

// Test if s.css exists
if(file_exists(__DIR__ . "/s.css")) {
    echo "<p style='color:green'>✅ s.css exists</p>";
} else {
    echo "<p style='color:red'>❌ s.css NOT found</p>";
}

// Show current URL
echo "<h3>Current URL: " . (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]</h3>";
?>