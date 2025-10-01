<?php
session_start();
$conn = new mysqli("localhost", "root", "", "course_system");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = $_POST['username'];
    $p = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username='$u' AND password='$p'";
    $result = $conn->query($sql);
    if ($result->num_rows == 1) {
        $_SESSION['user'] = $result->fetch_assoc();
        header("Location: dashboard.php");
    } else {
        echo "<p style='color:red;'>Invalid login. Try again.</p>";
    }
}
?>

<h2>Login</h2>
<form method="post">
  Username: <input name="username"><br><br>
  Password: <input name="password" type="password"><br><br>
  <input type="submit" value="Login">
</form>
