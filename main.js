document.addEventListener("DOMContentLoaded", () => {

    /* ============================================================
       1. Carousel
    ============================================================ */
    const slides   = document.querySelectorAll(".carousel-slide");
    const prevBtn  = document.querySelector(".left-btn");
    const nextBtn  = document.querySelector(".right-btn");
    let currentIndex = 0;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle("active", i === index);
        });
    }

    if (slides.length && prevBtn && nextBtn) {
        nextBtn.addEventListener("click", () => {
            currentIndex = (currentIndex + 1) % slides.length;
            showSlide(currentIndex);
        });
        prevBtn.addEventListener("click", () => {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            showSlide(currentIndex);
        });
        setInterval(() => {
            currentIndex = (currentIndex + 1) % slides.length;
            showSlide(currentIndex);
        }, 5000);
    }

    /* ============================================================
       2. فلترة الفعاليات بالفئات (badge-category)
    ============================================================ */
    const categoryButtons = document.querySelectorAll(".badge-category");
    // يدعم كلاً من .ev-item (events.php) و .event-card (index.php)
    const getFilterableCards = () => document.querySelectorAll(".ev-item, .event-card, [data-category]");

    if (categoryButtons.length) {
        categoryButtons.forEach(button => {
            button.addEventListener("click", () => {
                categoryButtons.forEach(b => b.classList.remove("active"));
                button.classList.add("active");
                const selectedCategory = button.dataset.value;
                getFilterableCards().forEach(card => {
                    const cardCategory = (card.dataset.category || "").trim();
                    const isVisible = selectedCategory === "all" || cardCategory === selectedCategory;
                    card.style.display = isVisible ? "" : "none";
                });
            });
        });
    }

    /* ============================================================
       3. تمرير للفعالية عند وجود id في الرابط
    ============================================================ */
    const params  = new URLSearchParams(window.location.search);
    const eventId = params.get("id");
    if (eventId) {
        const targetCard = document.getElementById(eventId);
        if (targetCard) {
            setTimeout(() => {
                targetCard.scrollIntoView({ behavior: "smooth", block: "start" });
                targetCard.style.outline = "3px solid #29b6f6";
                targetCard.style.borderRadius = "18px";
            }, 400);
        }
    }

    /* ============================================================
       4. عرض موقع الفعالية
    ============================================================ */
    document.querySelectorAll(".show-location-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            const imageDiv = btn.nextElementSibling;
            if (imageDiv) {
                const isHidden = imageDiv.style.display === "none" || imageDiv.style.display === "";
                imageDiv.style.display = isHidden ? "block" : "none";
            }
        });
    });

    /* ============================================================
       5. المودال — فتح + تعبئة البيانات + التسجيل
    ============================================================ */
    const modalElement = document.getElementById("dynamicModal");
    const modalForm    = document.getElementById("modalForm");

    if (modalElement && modalForm) {
        document.querySelectorAll(".open-modal-btn").forEach(button => {
            button.addEventListener("click", (e) => {
                e.preventDefault();
                e.stopPropagation();

                const titleEl    = document.getElementById("modalTitle");
                const categoryEl = document.getElementById("modalCategory");
                const dateEl     = document.getElementById("modalDate");
                const locationEl = document.getElementById("modalLocation");
                const timeEl     = document.getElementById("modalTime");
                const imgEl      = document.getElementById("modalImage");

                if (titleEl)    titleEl.textContent    = button.dataset.title    || "";
                if (categoryEl) categoryEl.textContent = button.dataset.category || "";
                if (dateEl)     dateEl.textContent     = button.dataset.date     || "";
                if (locationEl) locationEl.textContent = button.dataset.location || "";
                if (timeEl)     timeEl.textContent     = button.dataset.time     || "";
                if (imgEl)      imgEl.src              = button.dataset.image    || "";

                const oldErr = document.getElementById("modalError");
                if (oldErr) oldErr.remove();
                modalForm.reset();

                const bsModal = new bootstrap.Modal(modalElement);
                bsModal.show();
            });
        });

        modalForm.addEventListener("submit", function (e) {
            e.preventDefault();

            const title    = document.getElementById("modalTitle")?.textContent    || "";
            const category = document.getElementById("modalCategory")?.textContent || "";
            const date     = document.getElementById("modalDate")?.textContent     || "";
            const location = document.getElementById("modalLocation")?.textContent || "";
            const time     = document.getElementById("modalTime")?.textContent     || "";
            const name     = document.getElementById("modalName").value.trim();
            const email    = document.getElementById("modalEmail").value.trim();

            if (name === "" || email === "") {
                let errDiv = document.getElementById("modalError");
                if (!errDiv) {
                    errDiv = document.createElement("div");
                    errDiv.id        = "modalError";
                    errDiv.className = "alert alert-danger mt-2 mb-0";
                    modalForm.prepend(errDiv);
                }
                const lang = localStorage.getItem("language") || "ar";
                errDiv.textContent = lang === "ar" ? "⚠️ يرجى تعبئة جميع الحقول" : "⚠️ Please fill in all fields";
                return;
            }

            const errDiv = document.getElementById("modalError");
            if (errDiv) errDiv.remove();

            alert(
                `✅ تم التسجيل بنجاح!\n` +
                `الفعالية: ${title}\nالفئة: ${category}\nالتاريخ: ${date}\n` +
                `المكان: ${location}\nالوقت: ${time}\nالاسم: ${name}\nالبريد: ${email}`
            );

            modalForm.reset();
            const modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (modalInstance) modalInstance.hide();
        });
    }

    /* ============================================================
       6. نموذج الاتصال
    ============================================================ */
    const contactForm = document.getElementById("contactForm");
    if (contactForm) {
        const nameInput    = document.getElementById("name");
        const emailInput   = document.getElementById("email");
        const messageInput = document.getElementById("message");
        const contactMessage = document.createElement('div');
        contactMessage.className = 'alert d-none';
        contactForm.prepend(contactMessage);

        contactForm.addEventListener("submit", function (event) {
            event.preventDefault();
            [nameInput, emailInput, messageInput].forEach(input => input.classList.remove("is-invalid"));
            contactMessage.className = 'alert d-none';
            contactMessage.textContent = '';
            let valid = true;
            const lang = localStorage.getItem("language") || "ar";

            if (nameInput.value.trim()    === "") { nameInput.classList.add("is-invalid");    valid = false; }
            if (emailInput.value.trim()   === "") { emailInput.classList.add("is-invalid");   valid = false; }
            if (messageInput.value.trim() === "") { messageInput.classList.add("is-invalid"); valid = false; }

            if (valid) {
                contactMessage.className = 'alert alert-success';
                contactMessage.textContent = lang === "ar" ? '✅ تم إرسال الرسالة بنجاح!' : '✅ Message sent successfully!';
                contactForm.reset();
            } else {
                contactMessage.className = 'alert alert-danger';
                contactMessage.textContent = lang === "ar"
                    ? '⚠️ الرجاء تعبئة جميع الحقول المطلوبة بشكل صحيح.'
                    : '⚠️ Please fill in all required fields correctly.';
            }
        });
    }

    /* ============================================================
       7. فلترة البحث — صفحة events
    ============================================================ */
    const filterBtn      = document.getElementById("filterBtn");
    const filterSearch   = document.getElementById("filterSearch");
    const filterCategory = document.getElementById("filterCategory");
    const filterLocation = document.getElementById("filterLocation");
    const noResults      = document.getElementById("noResults");

    function runFilter() {
        const q    = (filterSearch   ? filterSearch.value.trim().toLowerCase()   : "");
        const cat  = (filterCategory ? filterCategory.value.trim()               : "");
        const loc  = (filterLocation ? filterLocation.value.trim().toLowerCase() : "");

        const cols = document.querySelectorAll(".ev-col");
        let visible = 0;

        cols.forEach(col => {
            const title    = (col.dataset.title   || "");
            const desc     = (col.dataset.desc    || "");
            const colCat   = (col.dataset.category|| "").trim();
            const colLoc   = (col.dataset.location|| "").trim().toLowerCase();

            const matchQ   = !q   || title.includes(q)  || desc.includes(q);
            const matchCat = !cat || colCat === cat;
            const matchLoc = !loc || colLoc.includes(loc);

            const show = matchQ && matchCat && matchLoc;
            col.style.display = show ? "" : "none";
            if (show) visible++;
        });

        if (noResults) noResults.classList.toggle("d-none", visible > 0);
    }

    if (filterBtn) {
        filterBtn.addEventListener("click", runFilter);
    }
    // بحث فوري عند الكتابة
    [filterSearch, filterCategory, filterLocation].forEach(el => {
        if (el) el.addEventListener("input", runFilter);
    });

    /* ============================================================
       8. تبديل اللغة
    ============================================================ */
    const langAr = document.getElementById("lang-ar");
    const langEn = document.getElementById("lang-en");

    function setLanguage(lang) {
        localStorage.setItem("language", lang);
        applyLanguage(lang);
    }

    function applyLanguage(lang) {
        // تحديث كل العناصر التي تحمل data-ar و data-en
        document.querySelectorAll("[data-ar][data-en]").forEach(el => {
            const val = el.getAttribute(`data-${lang}`);
            if (val) {
                // إذا كان input أو textarea نحدث placeholder
                if (el.tagName === "INPUT" || el.tagName === "TEXTAREA") {
                    const phKey = `data-${lang}-placeholder`;
                    const ph = el.getAttribute(phKey);
                    if (ph) el.placeholder = ph;
                } else {
                    el.textContent = val;
                }
            }
        });

        // تحديث title الصفحة
        const titleEl = document.querySelector("title[data-ar][data-en]") ||
                        document.querySelector("title");
        if (titleEl && titleEl.getAttribute(`data-${lang}`)) {
            titleEl.textContent = titleEl.getAttribute(`data-${lang}`);
        }

        if (lang === "ar") {
            document.documentElement.dir  = "rtl";
            document.documentElement.lang = "ar";
        } else {
            document.documentElement.dir  = "ltr";
            document.documentElement.lang = "en";
        }

        // تمييز الزر النشط
        if (langAr) langAr.classList.toggle("flag-active", lang === "ar");
        if (langEn) langEn.classList.toggle("flag-active", lang === "en");
    }

    if (langAr) langAr.addEventListener("click", () => setLanguage("ar"));
    if (langEn) langEn.addEventListener("click", () => setLanguage("en"));

    const savedLang = localStorage.getItem("language") || "ar";
    applyLanguage(savedLang);

    /* ============================================================
       9. Scroll-to-top
    ============================================================ */
    const scrollTopBtn = document.getElementById("scrollTopBtn");
    if (scrollTopBtn) {
        window.addEventListener("scroll", () => {
            scrollTopBtn.classList.toggle("visible",
                document.body.scrollTop > 100 || document.documentElement.scrollTop > 100
            );
        });
        scrollTopBtn.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

    /* ============================================================
       10. Dark Mode
    ============================================================ */
    const darkBtn = document.getElementById("darkModeBtn") || document.querySelector(".dark-mode-btn");

    function applyDark(enabled) {
        document.body.classList.toggle("dark-mode", enabled);
        if (darkBtn) darkBtn.textContent = enabled ? "☀️" : "🌙";
    }

    const darkEnabled = localStorage.getItem("darkMode") === "enabled";
    applyDark(darkEnabled);

    if (darkBtn) {
        darkBtn.addEventListener("click", () => {
            const nowDark = !document.body.classList.contains("dark-mode");
            localStorage.setItem("darkMode", nowDark ? "enabled" : "disabled");
            applyDark(nowDark);
        });
    }

    /* ============================================================
       11. Dropdown أعضاء الفريق
    ============================================================ */
    const teamBtn  = document.getElementById("teamBtn");
    const teamList = document.getElementById("teamList");

    if (teamBtn && teamList) {
        teamBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            const isOpen = teamList.classList.contains("show");
            teamList.classList.toggle("show", !isOpen);
            teamBtn.classList.toggle("active", !isOpen);
        });
        document.addEventListener("click", (e) => {
            if (!teamBtn.contains(e.target) && !teamList.contains(e.target)) {
                teamList.classList.remove("show");
                teamBtn.classList.remove("active");
            }
        });
        teamList.addEventListener("click", (e) => {
            e.stopPropagation();
        });
    }

});