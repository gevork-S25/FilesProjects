<?php
session_start();
if ($_SESSION['user']['role'] != 'instructor') {
    echo "Access denied.";
    exit();
}

$conn = new mysqli("localhost", "root", "", "course_system");
$instructor_id = $_SESSION['user']['id'];

// ---------------- Handle Grade Updates ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['grade'])) {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];
    $grade = $_POST['grade'];

    $check = $conn->query("SELECT * FROM grades WHERE student_id=$student_id AND course_id=$course_id");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE grades SET grade='$grade' WHERE student_id=$student_id AND course_id=$course_id");
    } else {
        $conn->query("INSERT INTO grades (student_id, course_id, grade) VALUES ($student_id, $course_id, '$grade')");
    }
}

// ---------------- Handle Material Upload ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_material'])) {
    $title = $_POST['title'];
    $course_id = $_POST['course_id'];
    $file = $_FILES['file'];

    if ($file['error'] == 0) {
        $filename = basename($file['name']);
        $target = "materials/" . $filename;
        move_uploaded_file($file['tmp_name'], $target);
        $conn->query("INSERT INTO materials (course_id, title, filename) VALUES ($course_id, '$title', '$filename')");
    }
}

// ---------------- Handle Student Enrollment ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll_student'])) {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];

    // Check if already enrolled
    $check = $conn->query("SELECT * FROM enrollments WHERE student_id=$student_id AND course_id=$course_id");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO enrollments (student_id, course_id) VALUES ($student_id, $course_id)");
    }
}

// ---------------- Handle Student Removal ----------------
if (isset($_GET['remove_student'])) {
    $enroll_id = $_GET['remove_student'];
    $conn->query("DELETE FROM enrollments WHERE id = $enroll_id");
}

// ---------------- Fetch Instructor Courses ----------------
$courses = $conn->query("SELECT * FROM courses WHERE instructor_id = $instructor_id");
?>

<h2>Instructor Dashboard</h2>
<p>Welcome, <?php echo $_SESSION['user']['username']; ?>!</p>

<?php while ($course = $courses->fetch_assoc()): ?>
    <h3>Course: <?php echo $course['name']; ?></h3>
    <?php $course_id = $course['id']; ?>

    <!-- Grade Section -->
    <h4>Student Grades</h4>
    <?php
    $students = $conn->query("SELECT enrollments.id AS enroll_id, users.id as student_id, users.username, grades.grade
        FROM enrollments
        JOIN users ON enrollments.student_id = users.id
        LEFT JOIN grades ON grades.student_id = users.id AND grades.course_id = $course_id
        WHERE enrollments.course_id = $course_id");
    ?>

    <table border="1" cellpadding="5">
        <tr><th>Student</th><th>Grade</th><th>Update</th><th>Remove</th></tr>
        <?php while ($s = $students->fetch_assoc()): ?>
            <tr>
                <form method="post">
                    <td><?php echo $s['username']; ?></td>
                    <td>
                        <input name="grade" value="<?php echo $s['grade']; ?>" size="4">
                        <input type="hidden" name="student_id" value="<?php echo $s['student_id']; ?>">
                        <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                    </td>
                    <td><input type="submit" value="Save"></td>
                    <td>
                        <a href="?remove_student=<?php echo $s['enroll_id']; ?>" onclick="return confirm('Remove this student?')">Remove</a>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>

    <!-- Enroll Student Form -->
    <h4>Enroll a Student</h4>
    <form method="post">
        <select name="student_id" required>
            <?php
            $all_students = $conn->query("SELECT * FROM users WHERE role = 'student'");
            while ($stu = $all_students->fetch_assoc()):
            ?>
                <option value="<?php echo $stu['id']; ?>"><?php echo $stu['username']; ?></option>
            <?php endwhile; ?>
        </select>
        <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
        <input type="submit" name="enroll_student" value="Enroll">
    </form>

    <!-- Upload Materials -->
    <h4>Upload Course Material</h4>
    <form method="post" enctype="multipart/form-data">
        Title: <input name="title" required>
        File: <input type="file" name="file" required>
        <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
        <input type="submit" name="upload_material" value="Upload">
    </form>

    <!-- Display Materials -->
    <h4>Uploaded Materials</h4>
    <?php
    $materials = $conn->query("SELECT * FROM materials WHERE course_id = $course_id");
    ?>
    <ul>
        <?php while ($m = $materials->fetch_assoc()): ?>
            <li>
                <strong><?php echo $m['title']; ?>:</strong>
                <a href="materials/<?php echo $m['filename']; ?>" target="_blank">Download</a>
            </li>
        <?php endwhile; ?>
    </ul>

    <hr>
<?php endwhile; ?>

<a href="dashboard.php">Back</a>
