<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM events WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    $randomStmt = $pdo->query('SELECT * FROM events ORDER BY RAND() LIMIT 1');
    $event = $randomStmt->fetch();
    
    if (!$event) {
        header('Location: events.php');
        exit;
    }
}

$prevStmt = $pdo->prepare('SELECT id, title FROM events WHERE id < ? ORDER BY id DESC LIMIT 1');
$prevStmt->execute([$event['id']]);
$prevEvent = $prevStmt->fetch();

$nextStmt = $pdo->prepare('SELECT id, title FROM events WHERE id > ? ORDER BY id ASC LIMIT 1');
$nextStmt->execute([$event['id']]);
$nextEvent = $nextStmt->fetch();

$relStmt = $pdo->prepare('SELECT * FROM events WHERE category = ? AND id <> ? ORDER BY event_date ASC LIMIT 3');
$relStmt->execute([$event['category'], $event['id']]);
$related = $relStmt->fetchAll();

if (empty($related)) {
    $relStmt = $pdo->prepare('SELECT * FROM events WHERE id <> ? ORDER BY event_date ASC LIMIT 3');
    $relStmt->execute([$event['id']]);
    $related = $relStmt->fetchAll();
}

function fmtTime($t) {
    if (!$t || $t === '00:00:00') return '';
    return date('H:i', strtotime($t));
}
$timeStr = fmtTime($event['event_time']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($event['title']) ?> — تفاصيل الفعالية</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="detail-page">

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

<div class="container mt-4">
  <div class="nav-event-buttons">
    <?php if ($prevEvent): ?>
      <a href="event.php?id=<?= $prevEvent['id'] ?>" class="nav-btn prev">
        <span class="nav-arrow">→</span> 
        <span class="nav-text" data-ar="السابق" data-en="Previous">السابق</span>
        <small class="nav-title-sm d-none d-sm-inline">(<?= htmlspecialchars(mb_substr($prevEvent['title'], 0, 25)) ?>)</small>
      </a>
    <?php else: ?>
      <span class="nav-btn disabled">
        <span class="nav-arrow">→</span> 
        <span class="nav-text" data-ar="لا يوجد سابق" data-en="No Previous">لا يوجد سابق</span>
      </span>
    <?php endif; ?>
    
    <div class="event-counter">
      <span class="counter-icon">🎯</span>
      <span class="counter-title"><?= htmlspecialchars($event['title']) ?></span>
    </div>
    
    <?php if ($nextEvent): ?>
      <a href="event.php?id=<?= $nextEvent['id'] ?>" class="nav-btn next">
        <span class="nav-text" data-ar="التالي" data-en="Next">التالي</span>
        <small class="nav-title-sm d-none d-sm-inline">(<?= htmlspecialchars(mb_substr($nextEvent['title'], 0, 25)) ?>)</small>
        <span class="nav-arrow">←</span>
      </a>
    <?php else: ?>
      <span class="nav-btn disabled">
        <span class="nav-text" data-ar="لا يوجد تالي" data-en="No Next">لا يوجد تالي</span>
        <span class="nav-arrow">←</span>
      </span>
    <?php endif; ?>
  </div>
</div>

<div class="detail-hero" style="background-image: url('<?= htmlspecialchars($event['image'] ?: 'assets/img/2.jpg') ?>')">
  <div class="detail-hero-overlay">
    <div class="container">
      <a href="events.php" class="detail-breadcrumb" data-ar="← الفعاليات" data-en="← Events">← الفعاليات</a>
      <span class="detail-cat-tag"><?= htmlspecialchars($event['category']) ?></span>
      <h1 class="detail-hero-title"><?= htmlspecialchars($event['title']) ?></h1>
      <div class="detail-hero-meta">
        <span>📅 <?= date('d/m/Y', strtotime($event['event_date'])) ?></span>
        <?php if ($timeStr): ?><span>⏰ <?= htmlspecialchars($timeStr) ?></span><?php endif; ?>
        <span>📍 <?= htmlspecialchars($event['location']) ?></span>
        <span data-ar="🏛️ الجامعة الافتراضية" data-en="🏛️ Virtual University">🏛️ الجامعة الافتراضية</span>
      </div>
    </div>
  </div>
</div>

<div class="container detail-body">
  <div class="row g-4">

    <div class="col-lg-8">

      <div class="detail-desc-card">
        <div class="detail-section-label">
          <span class="label-icon">📖</span>
          <h2 data-ar="عن الفعالية" data-en="About the Event">عن الفعالية</h2>
        </div>
        <p class="detail-desc-text"><?= nl2br(htmlspecialchars($event['description'])) ?></p>
      </div>

      <div class="detail-actions-card">
        <div class="detail-section-label">
          <span class="label-icon">⚡</span>
          <h2 data-ar="إجراءات" data-en="Actions">إجراءات</h2>
        </div>
        <div class="detail-btns">
          <button id="calendarBtn" class="dbtn dbtn-primary">
            <span class="dbtn-icon">📅</span>
            <span class="dbtn-text" data-ar="أضف للتقويم" data-en="Add to Calendar">أضف للتقويم</span>
          </button>
          <button id="shareBtn" class="dbtn dbtn-outline">
            <span class="dbtn-icon">🔗</span>
            <span class="dbtn-text" data-ar="شارك الفعالية" data-en="Share Event">شارك الفعالية</span>
          </button>
          <a href="events.php" class="dbtn dbtn-ghost">
            <span class="dbtn-icon">←</span>
            <span class="dbtn-text" data-ar="كل الفعاليات" data-en="All Events">كل الفعاليات</span>
          </a>
        </div>
        <div id="eventMessage" class="detail-msg d-none"></div>
      </div>

    </div>

    <div class="col-lg-4">
      <div class="detail-info-card">
        <div class="detail-info-header">
          <span>📋</span>
          <h4 data-ar="تفاصيل الفعالية" data-en="Event Details">تفاصيل الفعالية</h4>
        </div>
        <div class="detail-info-body">
          <div class="detail-info-row">
            <div class="detail-info-icon">🏷️</div>
            <div>
              <div class="detail-info-label" data-ar="التصنيف" data-en="Category">التصنيف</div>
              <div class="detail-info-value">
                <span class="detail-cat-pill"><?= htmlspecialchars($event['category']) ?></span>
              </div>
            </div>
          </div>
          <div class="detail-info-row">
            <div class="detail-info-icon">📅</div>
            <div>
              <div class="detail-info-label" data-ar="التاريخ" data-en="Date">التاريخ</div>
              <div class="detail-info-value"><?= date('l، d/m/Y', strtotime($event['event_date'])) ?></div>
            </div>
          </div>
          <?php if ($timeStr): ?>
          <div class="detail-info-row">
            <div class="detail-info-icon">⏰</div>
            <div>
              <div class="detail-info-label" data-ar="الوقت" data-en="Time">الوقت</div>
              <div class="detail-info-value"><?= htmlspecialchars($timeStr) ?></div>
            </div>
          </div>
          <?php endif; ?>
          <div class="detail-info-row">
            <div class="detail-info-icon">📍</div>
            <div>
              <div class="detail-info-label" data-ar="الموقع" data-en="Location">الموقع</div>
              <div class="detail-info-value"><?= htmlspecialchars($event['location']) ?></div>
            </div>
          </div>
          <div class="detail-info-row">
            <div class="detail-info-icon">🏛️</div>
            <div>
              <div class="detail-info-label" data-ar="المنظم" data-en="Organizer">المنظم</div>
              <div class="detail-info-value" data-ar="الجامعة الافتراضية" data-en="Virtual University">الجامعة الافتراضية</div>
            </div>
          </div>
        </div>
        <a href="events.php" class="detail-info-footer-btn"
           data-ar="← عرض كل الفعاليات" data-en="← View All Events">← عرض كل الفعاليات</a>
      </div>
    </div>

  </div>

  <?php if (!empty($related)): ?>
  <div class="detail-related mt-5">
    <div class="detail-related-head">
      <h3 data-ar="قد يعجبك أيضاً" data-en="You May Also Like">قد يعجبك أيضاً</h3>
      <a href="events.php" data-ar="عرض الكل ←" data-en="View All ←">عرض الكل ←</a>
    </div>
    <div class="row g-3 mt-2">
      <?php foreach ($related as $r): ?>
        <div class="col-sm-6 col-md-4">
          <a href="event.php?id=<?= $r['id'] ?>" class="rel-card-link">
            <div class="rel-card h-100">
              <div class="rel-card-img">
                <img src="<?= htmlspecialchars($r['image'] ?: 'assets/img/2.jpg') ?>"
                     alt="<?= htmlspecialchars($r['title']) ?>">
                <span class="rel-cat"><?= htmlspecialchars($r['category']) ?></span>
              </div>
              <div class="rel-card-body">
                <h6 class="rel-title"><?= htmlspecialchars($r['title']) ?></h6>
                <p class="rel-desc"><?= htmlspecialchars(mb_substr($r['description'], 0, 70)) ?>...</p>
                <div class="rel-meta">
                  <span>📅 <?= date('d/m/Y', strtotime($r['event_date'])) ?></span>
                  <span>📍 <?= htmlspecialchars($r['location']) ?></span>
                </div>
                <div class="rel-more" data-ar="اقرأ المزيد ←" data-en="Read More ←">اقرأ المزيد ←</div>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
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
<script>
document.addEventListener("DOMContentLoaded", () => {
    const lang  = localStorage.getItem("language") || "ar";
    const eTitle = <?= json_encode($event['title']) ?>;
    const eDate  = <?= json_encode($event['event_date']) ?>;
    const eLoc   = <?= json_encode($event['location']) ?>;
    const eDesc  = <?= json_encode($event['description']) ?>;
    const eUrl   = window.location.href;
    const msg    = document.getElementById("eventMessage");

    function showMsg(text, ok = true) {
        if (!msg) return;
        msg.textContent = text;
        msg.className = "detail-msg " + (ok ? "ok" : "warn");
        msg.classList.remove("d-none");
        setTimeout(() => msg.classList.add("d-none"), 4000);
    }

    document.getElementById("calendarBtn")?.addEventListener("click", () => {
        const d = eDate.replace(/-/g, "");
        const ics = ["BEGIN:VCALENDAR","VERSION:2.0","PRODID:-//VU//EN",
            "BEGIN:VEVENT","SUMMARY:"+eTitle,
            "DESCRIPTION:"+eDesc.replace(/\n/g,"\\n"),
            "DTSTART:"+d+"T090000","DTEND:"+d+"T110000",
            "LOCATION:"+eLoc,"END:VEVENT","END:VCALENDAR"].join("\r\n");
        const a = Object.assign(document.createElement("a"), {
            href: URL.createObjectURL(new Blob([ics],{type:"text/calendar"})),
            download: "event.ics"
        });
        document.body.appendChild(a); a.click(); document.body.removeChild(a);
        showMsg(lang === "ar" ? "✅ تم تنزيل ملف التقويم بنجاح." : "✅ Calendar file downloaded.");
    });

    document.getElementById("shareBtn")?.addEventListener("click", async () => {
        if (navigator.share) {
            try {
                await navigator.share({title: eTitle, text: eDesc, url: eUrl});
                showMsg(lang === "ar" ? "✅ تمت المشاركة بنجاح." : "✅ Shared successfully.");
            } catch {
                showMsg(lang === "ar" ? "⚠️ تم إلغاء المشاركة." : "⚠️ Share cancelled.", false);
            }
        } else {
            await navigator.clipboard.writeText(eUrl);
            showMsg(lang === "ar" ? "✅ تم نسخ رابط الفعالية." : "✅ Link copied to clipboard.");
        }
    });
});
</script>
</body>
</html>