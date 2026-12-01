
<?php

require 'session.php';
require 'db.php';

$sql = "SELECT matric, name, role
        FROM users
        ORDER BY matric ASC";

$result = $conn->query($sql);

$users = [];
$totalStudents = 0;
$totalLecturers = 0;

while ($row = $result->fetch_assoc()) {

    $users[] = $row;

    if ($row['role'] === 'student') {
        $totalStudents++;
    }

    if ($row['role'] === 'lecturer') {
        $totalLecturers++;
    }
}

$totalUsers = count($users);

$message = $_SESSION['message'] ?? "";

unset($_SESSION['message']);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registered Users</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container wide-container">

        <h2>Registered Users</h2>

        <p class="subtitle">
            Manage all registered users in the system.
        </p>

        <div class="top-bar">

            <span>
                Welcome,
                <strong>
                    <?php echo htmlspecialchars($_SESSION['name']); ?>
                </strong>
            </span>

            <form action="logout.php" method="POST">

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <button type="submit" class="logout-btn">
                    Logout
                </button>

            </form>

        </div>

        <?php if ($message !== "") { ?>

            <div class="message success">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <div class="stats-container">

            <div class="stat-card">
                <p>Total Users</p>
                <h3><?php echo $totalUsers; ?></h3>
            </div>

            <div class="stat-card">
                <p>Students</p>
                <h3><?php echo $totalStudents; ?></h3>
            </div>

            <div class="stat-card">
                <p>Lecturers</p>
                <h3><?php echo $totalLecturers; ?></h3>
            </div>

        </div>

        <div class="table-wrapper">

            <table class="users-table">

                <thead>

                    <tr>
                        <th>Matric</th>
                        <th>Name</th>
                        <th>Level</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($users as $user) { ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($user['matric']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['name']) ?>
                            </td>

                            <td>

                                <span class="role-badge <?= htmlspecialchars($user['role']) ?>">

                                    <?= htmlspecialchars(ucfirst($user['role'])) ?>

                                </span>

                            </td>

                            <td>

                                <div class="row-actions">

                                    <a class="update-btn"
                                       href="update.php?matric=<?= urlencode($user['matric']) ?>">

                                        Update

                                    </a>

                                    <?php if ($user['matric'] !== $_SESSION['matric']) { ?>

                                        <form action="delete.php"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this user?');">

                                            <input type="hidden"
                                                   name="matric"
                                                   value="<?= htmlspecialchars($user['matric']) ?>">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                            <button type="submit"
                                                    class="delete-btn">
                                                Delete
                                            </button>

                                        </form>

                                    <?php } else { ?>

                                        <span class="current-user">
                                            Current user
                                        </span>

                                    <?php } ?>

                                </div>

                            </td>

                        </tr>

                    <?php } ?>

                    <?php if ($totalUsers === 0) { ?>

                        <tr>
                            <td colspan="4">
                                No registered users found.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <div class="action-bar">

            <a href="register.php" class="btn">
                + Register New User
            </a>

        </div>

    </div>

    <p class="footer">
        Web Development &mdash; Lab 5b
    </p>

</body>

</html>
