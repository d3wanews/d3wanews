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

// استقبال معرف المقال من الرابط
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM articles WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $article = $result->fetch_assoc();
} else {
    die("❌ المقال غير موجود.");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title><?php echo $article['title']; ?> - صحيفة الدعوة</title>
  <link rel="stylesheet" href="article-style.css">
</head>
<body>
  <header>
    <h1>صحيفة الدعوة</h1>
    <nav>
      <ul>
        <li><a href="index.php">الرئيسية</a></li>
        <li><a href="#">الأخبار</a></li>
        <li><a href="#">الأقسام</a></li>
        <li><a href="#">الأنشطة</a></li>
        <li><a href="#">الطلاب</a></li>
        <li><a href="#">الدعوة</a></li>
      </ul>
    </nav>
  </header>

  <main class="article">
    <h2><?php echo $article['title']; ?></h2>
    <p class="meta">
      القسم: <?php echo $article['section']; ?> | 
      الكاتب: <?php echo $article['author']; ?> | 
      التاريخ: <?php echo $article['publish_date']; ?>
    </p>
    <?php if (!empty($article['image'])): ?>
      <img src="<?php echo $article['image']; ?>" alt="صورة المقال">
    <?php endif; ?>
    <p><?php echo nl2br($article['content']); ?></p>
  </main>

  <footer>
    <p>© صحيفة الدعوة - كلية الدعوة وأصول الدين</p>
  </footer>
</body>
</html>
<?php
$conn->close();
?>
