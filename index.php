<?php
require_once 'db.php';
$featuredEvents = $pdo->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 3")->fetchAll();
$latestEvents = $pdo->query("SELECT * FROM events ORDER BY id DESC LIMIT 4")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-ar="فعاليات الجامعة الافتراضية" data-en="Virtual University Events">فعاليات الجامعة الافتراضية</title>
  <link rel="stylesheet" href="assets/styles.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <nav>
      <div class="logo-title">
        <img src="assets/img/img1.png" alt="شعار الموقع">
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
          <button class="dropbtn" id="teamBtn" data-ar="أعضاء الفريق ▾" data-en="Team Members ▾">أعضاء الفريق ▾</button>
          <ul class="dropdown-content" id="teamList">
            <li>alaa_285601</li>
            <li>mohmmed_287571</li>
            <li>masa_284157</li>
            <li>ghalia_301320</li>
            <li>mohamad_301085</li>
          </ul>
        </div>
      </div>
      <div class="language-switch">
        <img src="assets/img/A (2).png" alt="العربية" id="lang-ar" title="العربية" class="flag-icon">
        <img src="assets/img/E.png"     alt="English"  id="lang-en" title="English"  class="flag-icon">
      </div>
    </nav>
  </header>

  <main>
    <section class="highlight-events container py-5">
      <h3 data-ar="فعاليات بارزة لهذا الأسبوع" data-en="Featured Events of the Week">فعاليات بارزة لهذا الأسبوع</h3>
      <div class="carousel-container mt-4">
        <?php if (count($featuredEvents) === 0): ?>
          <div class="carousel-slide active">
            <h4 data-ar="لا توجد فعاليات مميزة حالياً" data-en="No featured events yet">لا توجد فعاليات مميزة حالياً</h4>
            <p data-ar="قم بإضافة فعالية من لوحة التحكم." data-en="Add an event from the dashboard.">قم بإضافة فعالية من لوحة التحكم.</p>
          </div>
        <?php else: ?>
          <?php foreach ($featuredEvents as $index => $event): ?>
            <div class="carousel-slide <?= $index === 0 ? 'active' : '' ?>">
              <h4><?= htmlspecialchars($event['title']) ?></h4>
              <img src="<?= htmlspecialchars($event['image'] ?: 'assets/img/2.jpg') ?>" alt="<?= htmlspecialchars($event['title']) ?>">
              <p><?= mb_substr(htmlspecialchars($event['description']), 0, 120) ?>...</p>
              <small><?= htmlspecialchars($event['category']) ?> | <?= htmlspecialchars($event['location']) ?> | <?= date('d/m/Y', strtotime($event['event_date'])) ?></small>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <button class="carousel-btn left-btn"></button>
      <button class="carousel-btn right-btn"></button>
    </section>

    <section class="categories container py-5">
      <h2 data-ar="تصنيفات سريعة" data-en="Quick Categories">تصنيفات سريعة</h2>
      <div class="categories-container mt-3">
        <?php
          $quickCats = [
            ['ar' => 'ثقافية',   'en' => 'Cultural'],
            ['ar' => 'اجتماعية', 'en' => 'Social'],
            ['ar' => 'ترفيهية',  'en' => 'Entertainment'],
            ['ar' => 'تعليمية',  'en' => 'Educational'],
            ['ar' => 'موسيقية',  'en' => 'Musical'],
            ['ar' => 'برمجية',   'en' => 'Tech'],
          ];
        ?>
        <?php foreach ($quickCats as $cat): ?>
          <span class="badge-category btn btn-outline-primary btn-sm me-2 mb-2"
                data-ar="<?= $cat['ar'] ?>" data-en="<?= $cat['en'] ?>"
                data-value="<?= $cat['ar'] ?>"><?= $cat['ar'] ?></span>
        <?php endforeach; ?>
        <span class="badge-category btn btn-outline-secondary btn-sm me-2 mb-2 active"
              data-ar="الكل" data-en="All" data-value="all">الكل</span>
      </div>
    </section>

    <section class="latest-events container my-4">
      <h1 class="mb-4 text-center" data-ar="أحدث الفعاليات" data-en="Latest Events">أحدث الفعاليات</h1>
      <div class="row g-4">
        <?php if (empty($latestEvents)): ?>
          <div class="col-12">
            <div class="alert alert-info" data-ar="لا توجد فعاليات بعد. الرجاء إضافة فعاليات من لوحة التحكم." data-en="No events yet. Please add events from the dashboard.">
              لا توجد فعاليات بعد. الرجاء إضافة فعاليات من لوحة التحكم.
            </div>
          </div>
        <?php else: ?>
          <?php foreach ($latestEvents as $event): ?>
          <div class="col-md-6">
            <div class="card" data-category="<?= htmlspecialchars($event['category']) ?>">
              <a href="event.php?id=<?= $event['id'] ?>" style="text-decoration: none; color: inherit;">
                <img src="<?= htmlspecialchars($event['image'] ?: 'assets/img/2.jpg') ?>"
                     alt="<?= htmlspecialchars($event['title']) ?>" class="card-img-top">
                <div class="card-body">
                  <h3 class="card-title"><?= htmlspecialchars($event['title']) ?></h3>
                  <p class="card-text"><?= htmlspecialchars(mb_substr($event['description'], 0, 120)) ?>...</p>
                  <div class="mb-2">
                    <span class="badge bg-primary"><?= htmlspecialchars($event['category']) ?></span>
                    <small><?= date('d/m/Y', strtotime($event['event_date'])) ?></small>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <footer>
    <div class="footer-content container py-4">
      <div class="footer-section">
        <h3 data-ar="من نحن" data-en="About Us">من نحن</h3>
        <p data-ar="منصة متخصصة في عرض الفعاليات والأنشطة في الجامعة الافتراضية، نسعى لتوفير تجربة مميزة للمستخدمين."
           data-en="A platform specialized in virtual university events, aiming to provide an excellent user experience.">
          منصة متخصصة في عرض الفعاليات والأنشطة في الجامعة الافتراضية، نسعى لتوفير تجربة مميزة للمستخدمين.
        </p>
      </div>
      <div class="footer-section">
        <h3 data-ar="معلومات التواصل" data-en="Contact Information">معلومات التواصل</h3>
        <ul class="contact-info list-unstyled">
          <li>info@vu-events.com</li>
          <li>+963 982 711 822</li>
          <li>SVU Virtual University</li>
        </ul>
      </div>
      <div class="footer-section">
        <h3 data-ar="تابعنا" data-en="Follow Us">تابعنا</h3>
        <div class="social-links">
          <a href="https://svuonline.org"><img src="assets/img/img1.png" alt="logo"></a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; 2025 <span data-ar="دليل الفعاليات. جميع الحقوق محفوظة." data-en="Events Guide. All rights reserved.">دليل الفعاليات. جميع الحقوق محفوظة.</span>
    </div>
  </footer>

  <button id="scrollTopBtn" title="الرجوع للأعلى / Back to Top">⬆</button>
<button class="dark-mode-btn" id="darkModeBtn" title="تبديل الوضع الليلي / Toggle Dark Mode">🌙</button>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/main.js"></script>
</body>
</html>