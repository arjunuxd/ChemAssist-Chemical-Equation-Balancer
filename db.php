<?php
// ============================================================
//  ChemAssist — Database Connection
//  db.php
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Change if your XAMPP user differs
define('DB_PASS', '');            // Add password if set
define('DB_NAME', 'chemistry');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="color:#e74c3c;text-align:center;padding:20px;font-family:monospace;">
         ⚠ Database connection failed: ' . mysqli_connect_error() . '</div>');
}

mysqli_set_charset($conn, 'utf8mb4');