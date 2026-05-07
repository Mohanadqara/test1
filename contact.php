<?php
$success = '';
$error = '';
$name = '';
$email = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $error = 'يرجى تعبئة جميع الحقول.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'يرجى إدخال بريد إلكتروني صالح.';
    } else {
        $success = '✅ تم إرسال الرسالة بنجاح. سنتواصل معك قريباً.';
        $name = $email = $message = '';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-ar="اتصل بنا" data-en="Contact Us">اتصل بنا</title>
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

<!-- Hero Banner -->
<div class="contact-hero">
    <h1 data-ar="تواصل معنا" data-en="Get In Touch">تواصل معنا</h1>
    <p data-ar="نحن هنا للإجابة على استفساراتكم. الرجاء ملء النموذج أو التواصل عبر القنوات المتاحة."
       data-en="We are here to answer your inquiries. Please fill out the form or reach us through the available channels.">
        نحن هنا للإجابة على استفساراتكم. الرجاء ملء النموذج أو التواصل عبر القنوات المتاحة.
    </p>
</div>

<main class="container pb-5">

    <?php if ($success): ?>
        <div class="alert alert-success mb-4" role="alert"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger mb-4"  role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row g-4 align-items-start">

        <!-- نموذج الاتصال -->
        <div class="col-lg-7">
            <div class="contact-form-card">
                <h2 data-ar="أرسل لنا رسالة" data-en="Send Us a Message">أرسل لنا رسالة</h2>
                <p class="subtitle"
                   data-ar="سنرد عليك في أقرب وقت ممكن خلال ساعات العمل."
                   data-en="We'll get back to you as soon as possible during working hours.">
                    سنرد عليك في أقرب وقت ممكن خلال ساعات العمل.
                </p>

                <form id="contactForm" method="POST" novalidate>
                    <div class="mb-3">
                        <label for="name" class="form-label" data-ar="الاسم الكامل" data-en="Full Name">الاسم الكامل</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= htmlspecialchars($name) ?>" required
                               placeholder="اكتب اسمك الكامل"
                               data-ar-placeholder="اكتب اسمك الكامل"
                               data-en-placeholder="Enter your full name">
                        <div class="invalid-feedback" data-ar="الرجاء إدخال اسمك." data-en="Please enter your name.">الرجاء إدخال اسمك.</div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label" data-ar="البريد الإلكتروني" data-en="Email Address">البريد الإلكتروني</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= htmlspecialchars($email) ?>" required
                               placeholder="example@email.com"
                               data-ar-placeholder="example@email.com"
                               data-en-placeholder="example@email.com">
                        <div class="invalid-feedback" data-ar="الرجاء إدخال بريد إلكتروني صالح." data-en="Please enter a valid email.">الرجاء إدخال بريد إلكتروني صالح.</div>
                    </div>
                    <div class="mb-4">
                        <label for="message" class="form-label" data-ar="رسالتك" data-en="Your Message">رسالتك</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required
                                  placeholder="اكتب رسالتك هنا..."
                                  data-ar-placeholder="اكتب رسالتك هنا..."
                                  data-en-placeholder="Write your message here..."><?= htmlspecialchars($message) ?></textarea>
                        <div class="invalid-feedback" data-ar="الرجاء كتابة رسالتك." data-en="Please write your message.">الرجاء كتابة رسالتك.</div>
                    </div>
                    <button type="submit" class="btn-send" data-ar="✉️ إرسال الرسالة" data-en="✉️ Send Message">✉️ إرسال الرسالة</button>
                </form>
            </div>
        </div>

        <!-- معلومات التواصل -->
        <div class="col-lg-5">
            <div class="contact-info-card">
                <h5 data-ar="قنوات التواصل" data-en="Contact Channels">قنوات التواصل</h5>

                <a href="mailto:info@vu-events.com" class="contact-item">
                    <div class="contact-item-icon email">📧</div>
                    <div class="contact-item-text">
                        <strong data-ar="البريد الإلكتروني" data-en="Email">البريد الإلكتروني</strong>
                        <span>info@vu-events.com</span>
                    </div>
                </a>

                <a href="https://twitter.com/eventsyria" target="_blank" class="contact-item">
                    <div class="contact-item-icon twitter">🐦</div>
                    <div class="contact-item-text">
                        <strong data-ar="تويتر / X" data-en="Twitter / X">تويتر / X</strong>
                        <span>@eventsyria</span>
                    </div>
                </a>

                <a href="https://instagram.com/eventsyria" target="_blank" class="contact-item">
                    <div class="contact-item-icon instagram">📸</div>
                    <div class="contact-item-text">
                        <strong data-ar="إنستغرام" data-en="Instagram">إنستغرام</strong>
                        <span>@eventsyria</span>
                    </div>
                </a>

                <a href="https://youtube.com/eventsyria" target="_blank" class="contact-item">
                    <div class="contact-item-icon youtube">▶️</div>
                    <div class="contact-item-text">
                        <strong data-ar="يوتيوب" data-en="YouTube">يوتيوب</strong>
                        <span>Events Syria</span>
                    </div>
                </a>

                <a href="tel:+963982711822" class="contact-item">
                    <div class="contact-item-icon email">📞</div>
                    <div class="contact-item-text">
                        <strong data-ar="الهاتف" data-en="Phone">الهاتف</strong>
                        <span dir="ltr">+963 982 711 822</span>
                    </div>
                </a>
            </div>
        </div>

    </div>
</main>

<footer>
    <div class="footer-content container py-4">
        <div class="footer-section">
            <h3 data-ar="من نحن" data-en="About Us">من نحن</h3>
            <p data-ar="منصة متخصصة في عرض فعاليات الجامعة الافتراضية." data-en="A platform specialized in virtual university events.">منصة متخصصة في عرض فعاليات الجامعة الافتراضية.</p>
        </div>
        <div class="footer-section">
            <h3 data-ar="معلومات التواصل" data-en="Contact Information">معلومات التواصل</h3>
            <ul class="contact-info list-unstyled">
                <li>info@vu-events.com</li>
                <li>+963 982 711 822</li>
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