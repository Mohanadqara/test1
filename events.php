<?php
require_once 'db.php';
$events     = $pdo->query("SELECT * FROM events ORDER BY event_date ASC")->fetchAll();
$categories = $pdo->query("SELECT DISTINCT category FROM events ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-ar="الفعاليات" data-en="Events">الفعاليات</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<header>
  <nav>
    <div class="logo-title">
      <img src="assets/img/img1.png" alt="logo">
      <h3 class="site" data-ar="فعاليات الجامعة الافتراضية" data-en="Virtual University Events">فعاليات الجامعة الافتراضية</h3>
    </div>
    <div class="nav-links">
       <a href="index.php"   data-ar="الرئيسية"  data-en="Home">الرئيسية</a>
        <a href="events.php"  data-ar="الفعاليات" data-en="Events">الفعاليات</a>
        <a href="event.php"   data-ar="التفاصيل"  data-en="Details">التفاصيل</a>
        <a href="about.php"   data-ar="من نحن"    data-en="About Us">من نحن</a>
        <a href="contact.php" data-ar="اتصل بنا"  data-en="Contact Us">اتصل بنا</a>
        <a href="Admin/login.php" data-ar="تسجيل الدخول" data-en="Login">تسجيل الدخول</a>
      <div class="dropdown">
        <button class="dropbtn" id="teamBtn" data-ar="أعضاء الفريق ▾" data-en="Team ▾">أعضاء الفريق ▾</button>
        <ul class="dropdown-content" id="teamList">
          <li>alaa_285601</li><li>ahmad_zakaria_290425</li>
          <li>masa_284157</li><li>ghalia_301320</li><li>mohamad_301085</li>
        </ul>
      </div>
    </div>
    <div class="language-switch">
      <img src="assets/img/A (2).png" alt="AR" id="lang-ar" class="flag-icon">
      <img src="assets/img/E.png"     alt="EN" id="lang-en" class="flag-icon">
    </div>
  </nav>
</header>

<!-- Hero -->
<div class="events-hero">
  <h1 data-ar="جميع الفعاليات" data-en="All Events">جميع الفعاليات</h1>
  <p data-ar="اكتشف أحدث فعاليات الجامعة الافتراضية" data-en="Discover the latest virtual university events">اكتشف أحدث فعاليات الجامعة الافتراضية</p>
</div>

<div class="container py-5">

  <!-- بحث وفلترة -->
  <div class="search-box mb-5">
    <div class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="search-label" data-ar="🔍 ابحث عن فعالية" data-en="🔍 Search event">🔍 ابحث عن فعالية</label>
        <input type="text" id="filterSearch" class="search-input"
               placeholder="اكتب اسم الفعالية..."
               data-ar-placeholder="اكتب اسم الفعالية..."
               data-en-placeholder="Type event name...">
      </div>
      <div class="col-md-3">
        <label class="search-label" data-ar="🏷️ التصنيف" data-en="🏷️ Category">🏷️ التصنيف</label>
        <select id="filterCategory" class="search-input">
          <option value="" data-ar="جميع التصنيفات" data-en="All Categories">جميع التصنيفات</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="search-label" data-ar="📍 الموقع" data-en="📍 Location">📍 الموقع</label>
        <input type="text" id="filterLocation" class="search-input"
               placeholder="Zoom, Teams..."
               data-ar-placeholder="Zoom, Teams..."
               data-en-placeholder="Zoom, Teams...">
      </div>
      <div class="col-md-2">
        <button id="filterBtn" class="search-btn w-100" data-ar="بحث" data-en="Search">بحث</button>
      </div>
    </div>
  </div>

  <!-- الكروت -->
  <?php if (empty($events)): ?>
    <div class="alert alert-info text-center rounded-3"
         data-ar="لا توجد فعاليات مسجلة حالياً."
         data-en="No events registered yet.">لا توجد فعاليات مسجلة حالياً.</div>
  <?php else: ?>
    <div class="row g-4" id="eventsGrid">
      <?php foreach ($events as $ev): ?>
        <div class="col-sm-6 col-lg-4 ev-col"
             data-category="<?= htmlspecialchars($ev['category']) ?>"
             data-location="<?= htmlspecialchars($ev['location']) ?>"
             data-title="<?= htmlspecialchars(mb_strtolower($ev['title'])) ?>"
             data-desc="<?= htmlspecialchars(mb_strtolower(mb_substr($ev['description'],0,200))) ?>">
          <div class="ev-card h-100">
            <div class="ev-card-img">
              <img src="<?= htmlspecialchars($ev['image'] ?: 'assets/img/2.jpg') ?>"
                   alt="<?= htmlspecialchars($ev['title']) ?>">
              <span class="ev-badge"><?= htmlspecialchars($ev['category']) ?></span>
            </div>
            <div class="ev-card-body">
              <h3 class="ev-card-title"><?= htmlspecialchars($ev['title']) ?></h3>
              <p class="ev-card-desc"><?= htmlspecialchars(mb_substr($ev['description'], 0, 115)) ?>...</p>
              <div class="ev-card-meta">
                <span class="badge">📅 <?= date('d/m/Y', strtotime($ev['event_date'])) ?></span>
                <span class="badge">📍 <?= htmlspecialchars($ev['location']) ?></span>
                <?php if (substr($ev['event_time'],0,5) !== '00:00'): ?>
                <span class="badge">⏰ <?= substr($ev['event_time'],0,5) ?></span>
                <?php endif; ?>
              </div>
              <a href="event.php?id=<?= $ev['id'] ?>" class="ev-card-btn mt-auto"
                 data-ar="عرض التفاصيل" data-en="View Details">عرض التفاصيل ←</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div id="noResults" class="text-center py-5 d-none">
      <div style="font-size:56px">🔍</div>
      <p class="fs-5 text-muted mt-3" data-ar="لا توجد نتائج مطابقة." data-en="No matching results.">لا توجد نتائج مطابقة.</p>
    </div>
  <?php endif; ?>

</div>

<footer>
  <div class="footer-content container py-4">
    <div class="footer-section">
      <h3 data-ar="من نحن" data-en="About Us">من نحن</h3>
      <p data-ar="منصة فعاليات الجامعة الافتراضية." data-en="Virtual University Events Platform.">منصة فعاليات الجامعة الافتراضية.</p>
    </div>
    <div class="footer-section">
      <h3 data-ar="تواصل معنا" data-en="Contact">تواصل معنا</h3>
      <ul class="footer-contact-info"><li>info@vu-events.com</li><li>+963 982 711 822</li></ul>
    </div>
    <div class="footer-section">
      <h3 data-ar="تابعنا" data-en="Follow Us">تابعنا</h3>
      <div class="social-links"><a href="https://svuonline.org"><img src="assets/img/img1.png" alt="logo"></a></div>
    </div>
  </div>
  <div class="footer-bottom py-3">
    &copy; 2025 <span data-ar="دليل الفعاليات. جميع الحقوق محفوظة." data-en="Events Guide. All rights reserved.">دليل الفعاليات. جميع الحقوق محفوظة.</span>
  </div>
</footer>

<button id="scrollTopBtn">⬆</button>
<button class="dark-mode-btn" id="darkModeBtn">🌙</button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/main.js"></script>
</body>
</html>