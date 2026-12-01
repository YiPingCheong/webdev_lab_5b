
<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

require 'session.php';
require 'db.php';

$matric = $_GET['matric'] ?? "";

$message = "";

$sql = "SELECT matric, name, role
        FROM users
        WHERE matric = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $matric);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$stmt->close();

if (!$user) {

    header("Location: users.php");
    exit();

}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ""
    )) {

        http_response_code(403);
        exit("Invalid request.");

    }

    $name = trim($_POST['name']);

    $role = $_POST['role'];

    if (
        $name === "" ||
        strlen($name) > 100 ||
        !in_array($role, ['student', 'lecturer'], true)
    ) {

        $message = "Please enter valid details.";

    } else {

        $sql = "UPDATE users
                SET name = ?, role = ?
                WHERE matric = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sss",
            $name,
            $role,
            $matric
        );

        $stmt->execute();

        $stmt->close();

        if ($matric === $_SESSION['matric']) {

            $_SESSION['name'] = $name;
            $_SESSION['role'] = $role;

        }

        $_SESSION['message'] =
            "User updated successfully!";

        header("Location: users.php");

        exit();

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Update User</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <h2>Update User</h2>

        <p class="subtitle">
            Edit the registered user information.
        </p>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="form-group">

                <label for="matric">Matric Number</label>

                <input type="text"
                       id="matric"
                       value="<?= htmlspecialchars($user['matric']) ?>"
                       readonly>

            </div>

            <div class="form-group">

                <label for="name">Full Name</label>

                <input type="text"
                       id="name"
                       name="name"
                       maxlength="100"
                       value="<?= htmlspecialchars($user['name']) ?>"
                       required>

            </div>

            <div class="form-group">

                <label for="role">Access Level</label>

                <select id="role" name="role" required>

                    <option value="student"
                        <?= $user['role'] === 'student' ? 'selected' : '' ?>>

                        Student

                    </option>

                    <option value="lecturer"
                        <?= $user['role'] === 'lecturer' ? 'selected' : '' ?>>

                        Lecturer

                    </option>

                </select>

            </div>

            <button type="submit">Update</button>

            <a href="users.php" class="cancel-btn">
                Cancel
            </a>

        </form>

        <?php if ($message !== "") { ?>

            <div class="message error">

                <?= htmlspecialchars($message) ?>

            </div>

        <?php } ?>

    </div>

    <p class="footer">
        Web Development &mdash; Lab 5b
    </p>

</body>

</html>
