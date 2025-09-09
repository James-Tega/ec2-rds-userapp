
---

### 📄 `test_db.php`  
```php
<?php
// Database connection
$host = "your-rds-endpoint.amazonaws.com";
$user = "admin"; // your RDS username
$pass = "yourpassword"; // your RDS password
$db   = "myappdb"; // database created from schema.sql

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
