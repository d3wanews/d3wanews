<?php
// إعداد الاتصال بقاعدة البيانات
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "d3wa_news";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// استقبال البيانات من النموذج
$query   = isset($_GET['q']) ? trim($_GET['q']) : "";
$section = isset($_GET['section']) ? $_GET['section'] : "";
$date    = isset($_GET['date']) ? $_GET['date'] : "";

// بناء الاستعلام الديناميكي
$sql = "SELECT * FROM articles WHERE 1=1";

if (!empty($query)) {
    $sql .= " AND (title LIKE '%$query%' OR content LIKE '%$query%' OR author LIKE '%$query%')";
}
if (!empty($section)) {
    $sql .= " AND section = '$section'";
}
if (!empty($date)) {
    $sql .= " AND publish_date = '$date'";
}

$sql .= " ORDER BY publish_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>بحث متقدم - صحيفة الدعوة</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>صحيفة الدعوة</h1>
    <nav>
      <ul>
        <li><a href="index.php">الرئيسية</a></li>
        <li><a href="search.php">بحث متقدم</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <h2>بحث متقدم</h2>
    <form method="get" action="search.php" class="search-form">
      <input type="text" name="q" placeholder="ابحث عن مقال..." value="<?php echo htmlspecialchars($query); ?>">

      <select name="section">
        <option value="">اختر القسم</option>
        <option value="الأخبار">الأخبار</option>
        <option value="الأقسام العلمية">الأقسام العلمية</option>
        <option value="المكاتب الإدارية">المكاتب الإدارية</option>
        <option value="الطلاب">الطلاب</option>
        <option value="الأنشطة">الأنشطة</option>
        <option value="الدعوة">الدعوة</option>
      </select>

      <input type="date" name="date" value="<?php echo htmlspecialchars($date); ?>">

      <button type="submit">بحث</button>
    </form>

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
          echo "<p>❌ لا توجد نتائج مطابقة.</p>";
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
