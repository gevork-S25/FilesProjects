<?php
session_start();
if ($_SESSION['user']['role'] != 'admin') {
    echo "Access denied.";
    exit();
}

$conn = new mysqli("sql101.infinityfree.com", "if0_39387457", "x3WnJDBvoMiV", "if0_39387457_mycoursecomp424project");

// ----- Add New User -----
if (isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
}

// ----- Update User -----
if (isset($_POST['update_user'])) {
    $id = $_POST['user_id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $conn->query("UPDATE users SET username='$username', password='$password', role='$role' WHERE id=$id");
}

// ----- Delete User -----
if (isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    $conn->query("DELETE FROM users WHERE id=$id");
}

// ----- Get All Instructors -----
$instructors = $conn->query("SELECT * FROM users WHERE role = 'instructor'");

// ----- Get All Users -----
$users = $conn->query("SELECT * FROM users");
?>

<h2>Admin Dashboard</h2>
<p>Welcome, <?php echo $_SESSION['user']['username']; ?>!</p>

<!-- Add User Form -->
<h3>Add New User</h3>
<form method="post">
    Username: <input name="username" required><br>
    Password: <input name="password" required><br>
    Role:
    <select name="role">
        <option value="student">Student</option>
        <option value="instructor">Instructor</option>
        <option value="admin">Admin</option>
    </select><br>
    <input type="submit" name="add_user" value="Add User">
</form>

<hr>

<!-- Add Course Form -->
<h3>Add New Course</h3>
<form method="post">
    Course Name: <input name="coursename" required><br>
    Assign to Instructor:
    <select name="instructor_id">
        <?php mysqli_data_seek($instructors, 0); while ($inst = $instructors->fetch_assoc()): ?>
            <option value="<?php echo $inst['id']; ?>"><?php echo $inst['username']; ?></option>
        <?php endwhile; ?>
    </select><br>
    <input type="submit" name="add_course" value="Add Course">
</form>

<hr>

<!-- Manage Users -->
<h3>Manage All Users</h3>
<table border="1" cellpadding="5">
    <tr><th>ID</th><th>Username</th><th>Role</th><th>Password</th><th>Edit</th><th>Delete</th></tr>
    <?php while ($u = $users->fetch_assoc()): ?>
        <tr>
            <form method="post">
                <td><?php echo $u['id']; ?></td>
                <td><input name="username" value="<?php echo $u['username']; ?>"></td>
                <td>
                    <select name="role">
                        <option value="student" <?php if ($u['role'] == 'student') echo 'selected'; ?>>Student</option>
                        <option value="instructor" <?php if ($u['role'] == 'instructor') echo 'selected'; ?>>Instructor</option>
                        <option value="admin" <?php if ($u['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                    </select>
                </td>
                <td><input name="password" value="<?php echo $u['password']; ?>"></td>
                <td>
                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                    <input type="submit" name="update_user" value="Update">
                </td>
                <td>
                    <a href="?delete_user=<?php echo $u['id']; ?>" onclick="return confirm('Delete this user?')">Delete</a>
                </td>
            </form>
        </tr>
    <?php endwhile; ?>
</table>

<hr>
<a href="dashboard.php">Back</a>
