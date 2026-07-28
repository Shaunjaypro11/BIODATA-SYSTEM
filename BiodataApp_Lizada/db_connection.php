<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');         
define('DB_NAME', 'biodata_db');


$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);


if ($conn->connect_error) {
   
    die("
        <div style='font-family: \"IBM Plex Sans\", Arial, sans-serif; max-width:600px; margin:80px auto;
                    background:#FBEAE6; border:1px solid #f0c8c0; padding:28px 32px;
                    border-radius:8px; color:#A23B2E;'>
            <h2 style='font-family: \"Source Serif 4\", Georgia, serif; margin-bottom:10px;'>Database Connection Failed</h2>
            <p><strong>Error:</strong> " . htmlspecialchars($conn->connect_error) . "</p>
            <p style='margin-top:14px;'>Please make sure:</p>
            <ul style='margin-top:6px; padding-left:20px;'>
                <li>XAMPP's MySQL service is running.</li>
                <li>A database named <strong>biodata_db</strong> exists
                    (import <code>biodata_db.sql</code> via phpMyAdmin).</li>
                <li>The credentials in <code>db_connection.php</code> are correct.</li>
            </ul>
        </div>
    ");
}


$conn->set_charset("utf8mb4");
?>
