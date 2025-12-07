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

// جلب المقالات من قاعدة البيانات
$sql = "SELECT id, title, author, publish_date, section, content, image FROM articles ORDER BY publish_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>صحيفة الدعوة - الصفحة الرئيسية</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>صحيفة الدعوة</h1>
    <nav>
      <ul>
        <li><a href="index.php">الرئيسية</a></li>
        <li><a href="submit-article="#">الأخبار</a></li>
        <li><a href="#">الأقسام</a></li>
        <li><a href="#">الأنشطة</a></li>
        <li><a href="#">الطلاب</a></li>
        <li><a href="#">الدعوة</a></li>
        <li><a href="add-article.html">إضافة مقال</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <h2>أحدث المقالات</h2>
    <div class="articles">
      <?php
      if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              echo "<article>";
              if (!empty($row['image'])) {
                  echo "<img src='" . $row['image'] . "' alt='صورة المقال'>";
              }
              echo "<h3>" . $row['title'] . "</h3>";
              echo "<p class='meta'>القسم: " . $row['section'] . " | الكاتب: " . $row['author'] . " | التاريخ: " . $row['publish_date'] . "</p>";
              echo "<p>" . mb_substr($row['content'], 0, 150) . "...</p>";
              echo "<a href='article.php?id=" . $row['id'] . "' class='read-more'>اقرأ المزيد</a>";
              echo "</article>";
          }
      } else {
          echo "<p>لا توجد مقالات منشورة بعد.</p>";
      }
      ?>
    </div>
  </main>

  <footer>
    <p>© صحيفة الدعوة - كلية الدعوة وأصول الدين</p>
  </footer>
</body>
</html>
<?php
$conn->close();
?>
