
<?php

require 'db.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST['matric']);
    $name = trim($_POST['name']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (
        $matric === "" ||
        $name === "" ||
        $password === "" ||
        !in_array($role, ['student', 'lecturer'], true)
    ) {
        $message = "Please enter valid details.";
        $messageType = "error";

    } else {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO users
                (matric, name, password, role)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssss",
            $matric,
            $name,
            $hashedPassword,
            $role
        );

        try {
            $stmt->execute();

            $message = "Registration successful!";
            $messageType = "success";

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                $message = "Matric number already exists.";
            } else {
                $message = "Registration failed.";
            }

            $messageType = "error";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Registration</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2>User Registration</h2>

        <p class="subtitle">
            Create your account to get started.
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
                <label for="name">Full Name</label>

                <input type="text"
                       id="name"
                       name="name"
                       placeholder="Enter your full name"
                       maxlength="100"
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

            <div class="form-group">
                <label for="role">Role</label>

                <select id="role" name="role" required>
                    <option value="">Please select</option>
                    <option value="student">Student</option>
                    <option value="lecturer">Lecturer</option>
                </select>
            </div>

            <button type="submit">Submit</button>

        </form>

        <?php if ($message !== "") { ?>

            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <p class="login-link">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

    <p class="footer">
        Web Development &mdash; Lab 5b
    </p>

</body>
</html>
