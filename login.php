
<?php

session_start();

require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST['matric']);
    $password = $_POST['password'];

    $sql = "SELECT matric, name, password, role
            FROM users
            WHERE matric = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $matric);

    $stmt->execute();

    $result = $stmt->get_result();

    $user = $result->fetch_assoc();

    if (
        $user &&
        password_verify($password, $user['password'])
    ) {

        session_regenerate_id(true);

        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: users.php");
        exit();

    } else {

        $message = "Invalid matric number or password. Please try again.";

    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Login</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <h2>User Login</h2>

        <p class="subtitle">
            Login to access the user management system.
        </p>

        <form method="POST">

            <div class="form-group">

                <label for="matric">Matric Number</label>

                <input type="text"
                       id="matric"
                       name="matric"
                       placeholder="Enter matric number"
                       maxlength="10"
                       required>

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter your password"
                       required>

            </div>

            <button type="submit">Login</button>

        </form>

        <?php if ($message !== "") { ?>

            <div class="message error">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>

        <p class="login-link">

            Don't have an account?

            <a href="register.php">Register</a>

        </p>

    </div>

    <p class="footer">
        Web Development &mdash; Lab 5b
    </p>

</body>

</html>
