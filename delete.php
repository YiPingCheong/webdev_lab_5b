
<?php

require 'session.php';
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: users.php");
    exit();

}

if (!hash_equals(
    $_SESSION['csrf_token'],
    $_POST['csrf_token'] ?? ""
)) {

    http_response_code(403);
    exit("Invalid request.");

}

$matric = $_POST['matric'] ?? "";

if ($matric === "" || $matric === $_SESSION['matric']) {

    header("Location: users.php");
    exit();

}

$sql = "DELETE FROM users
        WHERE matric = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $matric);

$stmt->execute();

if ($stmt->affected_rows > 0) {

    $_SESSION['message'] =
        "User deleted successfully!";

}

$stmt->close();

header("Location: users.php");

exit();
