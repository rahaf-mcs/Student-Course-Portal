
/* =========================================
   Password Visibility
========================================= */

function togglePassword(inputId, button) {

    const input = document.getElementById(inputId);
    const icon = button.querySelector("i");

    if (!input || !icon) return;

    const isHidden = input.type === "password";

    input.type = isHidden ? "text" : "password";

    icon.classList.toggle("bi-eye", !isHidden);
    icon.classList.toggle("bi-eye-slash", isHidden);

    button.setAttribute(
        "aria-label",
        isHidden
            ? "إخفاء كلمة المرور"
            : "إظهار كلمة المرور"
    );

}


/* =========================================
   CSRF Token
========================================= */

function getCsrfToken() {

    return (
        document.getElementById("csrfToken")?.value ||
        document.getElementById("coursesList")?.dataset.csrfToken ||
        document.querySelector('meta[name="csrf-token"]')?.content ||
        document.querySelector('input[name="csrf_token"]')?.value ||
        ""
    );

}


/* =========================================
   Course Icons
========================================= */

const courseIcons = [

    "bi-code-slash",
    "bi-globe",
    "bi-window-stack",
    "bi-database",
    "bi-diagram-3",
    "bi-cpu",
    "bi-router",
    "bi-shield-check",
    "bi-terminal"

];


/* =========================================
   Create Course Card
========================================= */

function createCourseCard(course, index, enrolledCourses) {

    const courseId = Number(course.id);

    const isEnrolled = enrolledCourses.includes(courseId);

    const item = document.createElement("div");

    item.className = "col-md-6 col-lg-4 course-item";

    item.innerHTML = `

        <div class="card course-card h-100 shadow-sm">

            <div class="course-cover">

                <i class="bi ${courseIcons[index % courseIcons.length]}"></i>

            </div>

            <div class="card-body d-flex flex-column p-4">

                <span class="text-success small mb-2">
                    مقرر دراسي
                </span>

                <h5 class="fw-bold course-title"></h5>

                <p class="text-muted course-description"></p>

                <button
                    type="button"
                    class="btn w-100 mt-auto"
                ></button>

            </div>

        </div>

    `;

    /* Safe Text Rendering - XSS Protection */

    item.querySelector(".course-title").textContent =
        course.title ?? "";

    item.querySelector(".course-description").textContent =
        course.description ?? "";

    const button = item.querySelector("button");

    button.dataset.courseId = courseId;

    if (isEnrolled) {

        button.classList.add("btn-success");

        button.innerHTML =
            '<i class="bi bi-check-circle"></i> تم التسجيل';

        button.disabled = true;

    } else {

        button.classList.add("btn-primary", "enroll-btn");

        button.innerHTML =
            '<i class="bi bi-plus-circle"></i> التسجيل في المقرر';

    }

    return item;

}


/* =========================================
   Course Search
========================================= */

function filterCourses() {

    const search = document.getElementById("courseSearch");

    if (!search) return;

    const courses =
        document.querySelectorAll(".course-item");

    const counter =
        document.getElementById("courseCount");

    const noResults =
        document.getElementById("noResults");

    const keyword =
        search.value.trim().toLowerCase();

    let visibleCount = 0;

    courses.forEach(function (course) {

        const content =
            course.textContent.toLowerCase();

        const match =
            content.includes(keyword);

        course.classList.toggle("d-none", !match);

        if (match) visibleCount++;

    });

    if (counter) {

        counter.textContent = visibleCount;

    }

    if (noResults) {

        noResults.classList.toggle(
            "d-none",
            visibleCount !== 0
        );

    }

}


/* =========================================
   Load Courses - AJAX JSON API
========================================= */

async function loadCourses() {

    const coursesList =
        document.getElementById("coursesList");

    if (!coursesList || !coursesList.dataset.apiUrl) return;

    const loading =
        document.getElementById("coursesLoading");

    const errorBox =
        document.getElementById("coursesError");

    const noResults =
        document.getElementById("noResults");

    const counter =
        document.getElementById("courseCount");

    const search =
        document.getElementById("courseSearch");

    if (loading) {

        loading.classList.remove("d-none");

    }

    if (errorBox) {

        errorBox.classList.add("d-none");

    }

    if (noResults) {

        noResults.classList.add("d-none");

    }

    if (search) {

        search.disabled = true;

    }

    coursesList.replaceChildren();

    if (counter) {

        counter.textContent = "0";

    }

    try {

        const enrolledCourses = JSON.parse(
            coursesList.dataset.enrolled || "[]"
        ).map(Number);

        const response = await fetch(
            coursesList.dataset.apiUrl,
            {

                method: "GET",

                credentials: "same-origin",

                cache: "no-store",

                headers: {

                    "Accept": "application/json"

                }

            }
        );

        if (!response.ok) {

            throw new Error(
                "HTTP Error: " + response.status
            );

        }

        const courses = await response.json();

        if (!Array.isArray(courses)) {

            throw new Error("Invalid JSON response");

        }

        const fragment =
            document.createDocumentFragment();

        courses.forEach(function (course, index) {

            const card = createCourseCard(
                course,
                index,
                enrolledCourses
            );

            fragment.appendChild(card);

        });

        coursesList.appendChild(fragment);

        filterCourses();

    } catch (error) {

        console.error("Course loading error:", error);

        if (errorBox) {

            errorBox.classList.remove("d-none");

        }

    } finally {

        if (loading) {

            loading.classList.add("d-none");

        }

        if (search) {

            search.disabled = false;

        }

    }

}


/* =========================================
   Course Enrollment - AJAX
========================================= */

async function enrollCourse(button) {

    if (button.disabled) return;

    const coursesList =
        document.getElementById("coursesList");

    /* Redirect Guest Students */

    if (
        coursesList &&
        coursesList.dataset.loggedIn === "0"
    ) {

        window.location.href = "login.php";

        return;

    }

    const courseId = button.dataset.courseId;

    const originalText = button.innerHTML;

    const csrfToken = getCsrfToken();

    button.disabled = true;

    button.innerHTML = "جاري التسجيل...";

    try {

        const response = await fetch("ajax/enroll.php", {

            method: "POST",

            credentials: "same-origin",

            headers: {

                "Content-Type":
                    "application/x-www-form-urlencoded"

            },

            body: new URLSearchParams({

                course_id: courseId,

                csrf_token: csrfToken

            })

        });

        if (response.status === 401) {

            window.location.href = "login.php";

            return;

        }

        const data = await response.json();

        if (
            (response.ok && data.success) ||
            (
                (response.ok || response.status === 409) &&
                data.enrolled === true
            )
        ) {

            button.classList.remove(
                "btn-primary",
                "enroll-btn"
            );

            button.classList.add("btn-success");

            button.innerHTML =
                '<i class="bi bi-check-circle"></i> تم التسجيل';

            button.disabled = true;

            /* Update Local Enrollment State */

            if (coursesList?.dataset.enrolled !== undefined) {

                const enrolledCourses = JSON.parse(
                    coursesList.dataset.enrolled || "[]"
                ).map(Number);

                const id = Number(courseId);

                if (!enrolledCourses.includes(id)) {

                    enrolledCourses.push(id);

                }

                coursesList.dataset.enrolled =
                    JSON.stringify(enrolledCourses);

            }

        } else {

            alert(
                data.message ||
                "تعذر التسجيل في المقرر."
            );

            button.disabled = false;

            button.innerHTML = originalText;

        }

    } catch (error) {

        console.error(error);

        alert("حدث خطأ في الاتصال بالخادم.");

        button.disabled = false;

        button.innerHTML = originalText;

    }

}


/* =========================================
   Dashboard Messages
========================================= */

function showDashboardMessage(message, type = "success") {

    const messageBox =
        document.getElementById("dashboardMessage");

    if (!messageBox) {

        alert(message);

        return;

    }

    messageBox.className = "alert alert-" + type;

    messageBox.textContent = message;

}


/* =========================================
   Dashboard Statistics
========================================= */

function updateDashboardStatistics() {

    const enrolledElement =
        document.getElementById("enrolledCount");

    const remainingElement =
        document.getElementById("remainingCount");

    const totalElement =
        document.getElementById("totalCourses");

    const emptyCourses =
        document.getElementById("emptyCourses");

    const enrolledCount =
        document.querySelectorAll(
            ".enrolled-course-item"
        ).length;

    if (enrolledElement) {

        enrolledElement.textContent = enrolledCount;

    }

    if (remainingElement && totalElement) {

        const totalCourses =
            Number(totalElement.textContent.trim());

        remainingElement.textContent =
            Math.max(0, totalCourses - enrolledCount);

    }

    if (emptyCourses) {

        emptyCourses.classList.toggle(
            "d-none",
            enrolledCount !== 0
        );

    }

}


/* =========================================
   Course Unenrollment - AJAX
========================================= */

async function unenrollCourse(button) {

    if (button.disabled) return;

    const courseId = button.dataset.courseId;

    const courseTitle = button.dataset.courseTitle;

    const csrfToken = getCsrfToken();

    const originalText = button.innerHTML;

    const confirmed = confirm(

        "هل أنت متأكد من إلغاء التسجيل في مقرر:\n" +
        courseTitle + "؟"

    );

    if (!confirmed) return;

    button.disabled = true;

    button.innerHTML = "جاري إلغاء التسجيل...";

    try {

        const response = await fetch("ajax/unenroll.php", {

            method: "POST",

            credentials: "same-origin",

            headers: {

                "Content-Type":
                    "application/x-www-form-urlencoded"

            },

            body: new URLSearchParams({

                course_id: courseId,

                csrf_token: csrfToken

            })

        });

        if (response.status === 401) {

            window.location.href = "login.php";

            return;

        }

        const data = await response.json();

        if (response.ok && data.success) {

            const courseCard =
                document.getElementById(
                    "enrolled-course-" + courseId
                );

            if (courseCard) {

                courseCard.remove();

            }

            updateDashboardStatistics();

            showDashboardMessage(

                data.message ||
                "تم إلغاء التسجيل في المقرر بنجاح.",

                "success"

            );

        } else {

            showDashboardMessage(

                data.message ||
                "تعذر إلغاء التسجيل في المقرر.",

                "danger"

            );

            button.disabled = false;

            button.innerHTML = originalText;

        }

    } catch (error) {

        console.error(error);

        showDashboardMessage(

            "حدث خطأ في الاتصال بالخادم.",

            "danger"

        );

        button.disabled = false;

        button.innerHTML = originalText;

    }

}


/* =========================================
   Event Delegation
========================================= */

document.addEventListener("click", function (event) {

    const enrollButton =
        event.target.closest(".enroll-btn");

    if (enrollButton) {

        event.preventDefault();

        enrollCourse(enrollButton);

        return;

    }

    const unenrollButton =
        event.target.closest(".unenroll-btn");

    if (unenrollButton) {

        event.preventDefault();

        unenrollCourse(unenrollButton);

    }

});


/* =========================================
   Initialize Application
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const search =
        document.getElementById("courseSearch");

    if (search) {

        search.addEventListener(
            "input",
            filterCourses
        );

    }

    const retryButton =
        document.getElementById("retryCourses");

    if (retryButton) {

        retryButton.addEventListener(
            "click",
            loadCourses
        );

    }

    const coursesList =
        document.getElementById("coursesList");

    if (coursesList?.dataset.apiUrl) {

        loadCourses();

    }

});

/* =========================================
   Dark Mode & Light Mode
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const themeToggle =
        document.getElementById("themeToggle");

    const themeIcon =
        document.getElementById("themeIcon");

    const html = document.documentElement;

    if (!themeToggle || !themeIcon) return;


    /* Apply Selected Theme */

    function applyTheme(theme) {

        html.setAttribute("data-bs-theme", theme);

        const isDark = theme === "dark";

        themeIcon.classList.toggle(
            "bi-sun-fill",
            isDark
        );

        themeIcon.classList.toggle(
            "bi-moon-stars-fill",
            !isDark
        );

        const label = isDark
            ? "تفعيل الوضع النهاري"
            : "تفعيل الوضع الليلي";

        themeToggle.setAttribute(
            "aria-label",
            label
        );

        themeToggle.setAttribute(
            "title",
            label
        );

    }


    /* Save Theme Preference In Cookie */

    function saveTheme(theme) {

        const maxAge = 365 * 24 * 60 * 60;

        const secure =
            window.location.protocol === "https:"
                ? "; Secure"
                : "";

        document.cookie =
            "theme=" + theme +
            "; Max-Age=" + maxAge +
            "; Path=/" +
            "; SameSite=Lax" +
            secure;

    }


    /* Initialize Current Theme */

    const currentTheme =
        html.getAttribute("data-bs-theme");

    applyTheme(
        currentTheme === "dark"
            ? "dark"
            : "light"
    );


    /* Toggle Theme */

    themeToggle.addEventListener("click", function () {

        const currentTheme =
            html.getAttribute("data-bs-theme");

        const newTheme =
            currentTheme === "dark"
                ? "light"
                : "dark";

        applyTheme(newTheme);

        saveTheme(newTheme);

    });

});
