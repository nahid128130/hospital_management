<?php

require_once "backend/db.php";

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password)
        VALUES (?, ?)";

try {

    $stmt = $conn->prepare($sql);
    $stmt->execute([$username, $password]);

    echo "Admin account created successfully!";

} catch (PDOException $e) {

    echo "Admin account already exists or could not be created.";

}

?>