<?php
session_start();
if ($_SESSION['user']['role'] != 'student') {
    echo "Access denied.";
    exit();
}

$conn = new mysqli("localhost", "root", "", "course_system");
$user_id = $_SESSION['user']['id'];

// Get courses the student is enrolled in
$sql = "SELECT courses.name, grades.grade
        FROM enrollments
        JOIN courses ON enrollments.course_id = courses.id
        LEFT JOIN grades ON grades.course_id = courses.id AND grades.student_id = $user_id
        WHERE enrollments.student_id = $user_id";

$result = $conn->query($sql);
?>

<h2>Student Dashboard</h2>
<p>Welcome, <?php echo $_SESSION['user']['username']; ?>!</p>
<h3>Your Courses & Grades:</h3>
<table border="1" cellpadding="5">
  <tr><th>Course</th><th>Grade</th></tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['grade'] ?? 'N/A'; ?></td>
    </tr>
  <?php } ?>
</table>

<br>
<a href="dashboard.php">Back</a>
