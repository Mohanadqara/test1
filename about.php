<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-ar="من نحن" data-en="About Us">من نحن</title>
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

<main class="container py-5">
    <section class="info-section mb-5">
        <h2 data-ar="هدفنا، رؤيتنا ورسالتنا" data-en="Our Goal, Vision, and Mission">هدفنا، رؤيتنا ورسالتنا</h2>
        <p>
            <strong data-ar="هدف الدليل:" data-en="Guide Goal:">هدف الدليل:</strong>
            <span data-ar="منصة متكاملة وسهلة الاستخدام للطلاب وأعضاء الجامعة الافتراضية للتعرف على أهم الفعاليات وجدولتها."
                  data-en="An integrated and user-friendly platform for students and community members to discover and plan the most important events.">
                منصة متكاملة وسهلة الاستخدام للطلاب وأعضاء الجامعة الافتراضية للتعرف على أهم الفعاليات وجدولتها.
            </span>
        </p>
        <p>
            <strong data-ar="رؤيتنا:" data-en="Our Vision:">رؤيتنا:</strong>
            <span data-ar="أن نصبح المصدر الأول لجميع فعاليات الجامعة الافتراضية، وأن نسهل وصول الطلاب إلى الأحداث الثقافية والتعليمية والترفيهية."
                  data-en="To become the primary source for all virtual university events and make it easy for students to access cultural, educational, and entertainment activities.">
                أن نصبح المصدر الأول لجميع فعاليات الجامعة الافتراضية، وأن نسهل وصول الطلاب إلى الأحداث الثقافية والتعليمية والترفيهية.
            </span>
        </p>
        <p>
            <strong data-ar="رسالتنا:" data-en="Our Mission:">رسالتنا:</strong>
            <span data-ar="تقديم معلومات دقيقة ومحدثة عن الفعاليات، ودعم المجتمع الطلابي في تنظيم حضور فاعل وممتع."
                  data-en="Provide accurate and updated event information and support the student community in organizing active and enjoyable participation.">
                تقديم معلومات دقيقة ومحدثة عن الفعاليات، ودعم المجتمع الطلابي في تنظيم حضور فاعل وممتع.
            </span>
        </p>
    </section>

    <section class="team-section mb-5">
        <h2 data-ar="فريق عمل الدليل" data-en="Our Team">فريق عمل الدليل</h2>
        <div class="team-grid">
            <div class="team-card">
                <img src="assets/img/pp.png" alt="الاء قرة حسن">
                <h5 data-ar="الاء قرة حسن" data-en="Alaa Qara Hassan">الاء قرة حسن</h5>
                <p data-ar="قائدة المشروع والابتكار" data-en="Project and Innovation Leader">قائدة المشروع والابتكار</p>
            </div>
            <div class="team-card">
                <img src="assets/img/a.png" alt="محمد محمد فراس خاص">
                <h5 data-ar="محمد محمد فراس خاص" data-en="Mohammad Mohammad Firas Khas">محمد محمد فراس خاص</h5>
                <p data-ar="مطور الواجهة الأمامية " data-en="Front-end ">مطور الواجهة الأمامية </p>
            </div>
            <div class="team-card">
                <img src="assets/img/z.png" alt="غالية النابلسي">
                <h5 data-ar="غالية النابلسي" data-en="Ghalia Al-Nabulsi">غالية النابلسي</h5>
                <p data-ar="مصممة تجربة المستخدم (UX/UI)" data-en="Back-end Developer">مصمم الواجهة الخلفية</p>
            </div>
            <div class="team-card">
                <img src="assets/img/nn.png" alt="محمد علاء الدين">
                <h5 data-ar="محمد علاء الدين" data-en="Mohammed Alaa Eldin">محمد علاء الدين</h5>
                <p data-ar="مدير التسويق والمحتوى" data-en="control Panel Designer">مصممة لوحة الأدمن </p>
            </div>
            <div class="team-card">
                <img src="assets/img/cc.png" alt="ماسة زرزور">
                <h5 data-ar="ماسة زرزور" data-en="Masa Zarzur">ماسة زرزور</h5>
                <p data-ar="مدققة جودة (Quality Assurance)" data-en="Quality Assurance (QA)">مدققة جودة (Quality Assurance)</p>
            </div>
        </div>
    </section>

    <section class="info-section mb-5">
        <h2 data-ar="سياسات الدليل ومعايير النشر" data-en="Guide Policies and Publishing Standards">سياسات الدليل ومعايير النشر</h2>
        <ul class="list-group mt-3">
            <li class="list-group-item">
                <strong data-ar="سياسة التقديم:" data-en="Submission Policy:">سياسة التقديم:</strong>
                <span data-ar="يجب أن تكون الفعالية ذات هدف واضح وخدمة مجتمعية أو ترفيهية حقيقية."
                      data-en="The event must have a clear goal and provide genuine community or entertainment value.">
                    يجب أن تكون الفعالية ذات هدف واضح وخدمة مجتمعية أو ترفيهية حقيقية.
                </span>
            </li>
            <li class="list-group-item">
                <strong data-ar="معايير النشر:" data-en="Publishing Standards:">معايير النشر:</strong>
                <span data-ar="يتم مراجعة كل فعالية قبل النشر للتأكد من خلوها من أي محتوى مسيء أو غير لائق."
                      data-en="All events are reviewed before publishing to ensure they contain no offensive content.">
                    يتم مراجعة كل فعالية قبل النشر للتأكد من خلوها من أي محتوى مسيء أو غير لائق.
                </span>
            </li>
            <li class="list-group-item">
                <strong data-ar="حقوق الملكية:" data-en="Copyright:">حقوق الملكية:</strong>
                <span data-ar="يجب أن يمتلك منظم الفعالية كافة الحقوق اللازمة للصور والنصوص المستخدمة."
                      data-en="Event organizers must own all rights to the images and text used.">
                    يجب أن يمتلك منظم الفعالية كافة الحقوق اللازمة للصور والنصوص المستخدمة.
                </span>
            </li>
        </ul>
    </section>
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