<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user'];
echo "<h2>Welcome, " . $user['username'] . "!</h2>";
echo "Your role is: <strong>" . $user['role'] . "</strong><br><br>";

if ($user['role'] == 'admin') {
    echo "<a href='admin.php'>Go to Admin Dashboard</a><br>";
} elseif ($user['role'] == 'instructor') {
    echo "<a href='instructor.php'>Go to Instructor Dashboard</a><br>";
} elseif ($user['role'] == 'student') {
    echo "<a href='student.php'>Go to Student Dashboard</a><br>";
}

echo "<br><a href='logout.php'>Logout</a>";
?>
