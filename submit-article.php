<?php
// إعداد الاتصال بقاعدة البيانات
$servername = "localhost";
$username   = "root";       // ضع اسم المستخدم الخاص بقاعدة البيانات
$password   = "";           // ضع كلمة المرور الخاصة بقاعدة البيانات
$dbname     = "d3wa_news";  // اسم قاعدة البيانات

$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// استقبال البيانات من النموذج
$title   = $_POST['title'];
$author  = $_POST['author'];
$date    = $_POST['date'];
$section = $_POST['section'];
$content = $_POST['content'];

// معالجة رفع الصورة
$image = "";
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $target_dir  = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image = $target_file;
    }
}

// إدخال البيانات في قاعدة البيانات
$sql = "INSERT INTO articles (title, author, publish_date, section, content, image)
        VALUES ('$title', '$author', '$date', '$section', '$content', '$image')";

if ($conn->query($sql) === TRUE) {
    echo "✅ تم نشر المقال بنجاح!";
    echo "<br><a href='index.php'>العودة للصفحة الرئيسية</a>";
} else {
    echo "❌ خطأ: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
