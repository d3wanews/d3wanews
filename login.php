<?php
session_start();
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "d3wa_news";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$user'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "❌ كلمة المرور غير صحيحة.";
        }
    } else {
        $error = "❌ المستخدم غير موجود.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تسجيل الدخول - صحيفة الدعوة</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <h2>تسجيل الدخول</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post" action="login.php">
      <label>اسم المستخدم:</label>
      <input type="text" name="username" required>
      <label>كلمة المرور:</label>
      <input type="password" name="password" required>
      <button type="submit">دخول</button>
    </form>
  </main>
</body>
</html>
