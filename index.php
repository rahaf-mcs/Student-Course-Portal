
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db.php";

$pageTitle = "الرئيسية | بوابة الطالب";

/* Get all courses */

$stmt = $pdo->query("SELECT * FROM courses ORDER BY id");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$courseCount = count($courses);

/* Check student login */

$isLoggedIn = isset($_SESSION["student_id"]);

/* Get enrolled courses */

$enrolledCourses = [];

if ($isLoggedIn) {

    $stmt = $pdo->prepare(
        "SELECT course_id FROM enrollments
         WHERE student_id = ?"
    );

    $stmt->execute([
        (int) $_SESSION["student_id"]
    ]);

    $enrolledCourses = array_map(
        "intval",
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );

}

require_once "includes/header.php";

?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-7">

                <span class="hero-label">
                    منصتك الأكاديمية المتكاملة
                </span>

                <h1>
                    مستقبلك يبدأ
                    <span>من هنا</span>
                </h1>

                <p>
                    اكتشف المقررات الدراسية، وسجل في المقررات
                    التي تناسب اهتماماتك، وأدر مسيرتك التعليمية
                    بسهولة من خلال بوابة الطالب.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    <a href="#courses"
                       class="btn btn-primary btn-lg">

                        <i class="bi bi-book"></i>
                        استكشف المقررات

                    </a>

                    <?php if ($isLoggedIn): ?>

                        <a href="dashboard.php"
                           class="btn btn-outline-primary btn-lg">

                            <i class="bi bi-speedometer2"></i>
                            لوحة التحكم

                        </a>

                    <?php else: ?>

                        <a href="register.php"
                           class="btn btn-outline-primary btn-lg">

                            إنشاء حساب

                        </a>

                    <?php endif; ?>

                </div>

            </div>

            <div class="col-lg-5 text-center">

                <div class="hero-illustration">

                    <i class="bi bi-mortarboard-fill"></i>

                    <h3>بوابة الطالب</h3>

                    <p>تعلم، تطور، تميز</p>

                </div>

            </div>

        </div>
    </div>
</section>

<section class="stats-section">

    <div class="container">

        <div class="row g-3 text-center">

            <div class="col-md-4">

                <div class="stat-card">

                    <i class="bi bi-journal-bookmark"></i>

                    <h2><?= $courseCount ?></h2>

                    <p>مقررات دراسية متاحة</p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="stat-card">

                    <i class="bi bi-clock-history"></i>

                    <h2>24/7</h2>

                    <p>إمكانية الوصول</p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="stat-card">

                    <i class="bi bi-laptop"></i>

                    <h2>100%</h2>

                    <p>إدارة إلكترونية للمقررات</p>

                </div>

            </div>

        </div>

    </div>

</section>

<section id="courses" class="courses-section">

    <div class="container">

        <div class="section-heading text-center">

            <span>ابدأ رحلتك التعليمية</span>

            <h2>المقررات الدراسية المتاحة</h2>

            <p>اختر المقرر المناسب لتطوير معرفتك ومهاراتك.</p>

        </div>

        <div class="row g-4">

            <?php

            $icons = [
                "code-slash",
                "globe",
                "window-stack",
                "database",
                "diagram-3",
                "cpu",
                "router",
                "shield-lock",
                "terminal"
            ];

            ?>

            <?php foreach ($courses as $index => $course): ?>

                <?php

                $isEnrolled = in_array(
                    (int) $course["id"],
                    $enrolledCourses,
                    true
                );

                ?>

                <div class="col-md-6 col-lg-4">

                    <article class="course-card">

                        <div class="course-icon">

                            <i class="bi bi-<?= $icons[$index % count($icons)] ?>"></i>

                        </div>

                        <div class="course-content">

                            <span class="course-label">
                                مقرر دراسي
                            </span>

                            <h4>
                                <?= htmlspecialchars($course["title"]) ?>
                            </h4>

                            <p>
                                <?= htmlspecialchars($course["description"]) ?>
                            </p>

                            <?php if ($isEnrolled): ?>

                                <button
                                    type="button"
                                    class="btn btn-success w-100"
                                    disabled
                                >

                                    <i class="bi bi-check-circle"></i>
                                    تم التسجيل

                                </button>

                            <?php elseif ($isLoggedIn): ?>

                                <button
                                    type="button"
                                    class="btn btn-primary w-100 enroll-btn"
                                    data-course-id="<?= (int) $course["id"] ?>"
                                >

                                    <i class="bi bi-plus-circle"></i>
                                    التسجيل في المقرر

                                </button>

                            <?php else: ?>

                                <a href="login.php"
                                   class="btn btn-primary w-100">

                                    <i class="bi bi-arrow-left"></i>
                                    التسجيل في المقرر

                                </a>

                            <?php endif; ?>

                        </div>

                    </article>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php require_once "includes/footer.php"; ?>
