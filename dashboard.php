<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة مقال جديد - صحيفة الدعوة</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>لوحة التحكم - صحيفة الدعوة</h1>
  </header>

  <main>
    <h2>إضافة مقال جديد</h2>
    <form action="submit-article.php" method="post" enctype="multipart/form-data">
      <label for="title">عنوان المقال:</label>
      <input type="text" id="title" name="title" required>

      <label for="author">اسم الكاتب:</label>
      <input type="text" id="author" name="author" required>

      <label for="date">تاريخ النشر:</label>
      <input type="date" id="date" name="date" required>

      <label for="section">القسم:</label>
      <select id="section" name="section" required>
        <option value="الأخبار">الأخبار</option>
        <option value="الأقسام العلمية">الأقسام العلمية</option>
        <option value="المكاتب الإدارية">المكاتب الإدارية</option>
        <option value="الطلاب">الطلاب</option>
        <option value="الأنشطة">الأنشطة</option>
        <option value="الدعوة">الدعوة</option>
      </select>

      <label for="image">صورة المقال:</label>
      <input type="file" id="image" name="image" accept="image/*">

      <label for="content">المحتوى:</label>
      <textarea id="content" name="content" rows="10" required></textarea>

      <button type="submit">نشر المقال</button>
    </form>
  </main>

  <footer>
    <p>© صحيفة الدعوة - كلية الدعوة وأصول الدين</p>
  </footer>
</body>
</html>
