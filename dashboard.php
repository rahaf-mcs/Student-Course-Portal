
<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

require_once "db.php";

$pageTitle = "لوحة التحكم | بوابة الطالب";

$studentId = (int) $_SESSION["student_id"];

/* CSRF Token */

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

/* Get all courses count */

$stmt = $pdo->query("SELECT COUNT(*) FROM courses");

$totalCourses = (int) $stmt->fetchColumn();

/* Get student's enrolled courses */

$stmt = $pdo->prepare("
    SELECT
        courses.id,
        courses.title,
        courses.description,
        enrollments.enrolled_at
    FROM enrollments
    INNER JOIN courses
        ON enrollments.course_id = courses.id
    WHERE enrollments.student_id = ?
    ORDER BY enrollments.enrolled_at DESC
");

$stmt->execute([$studentId]);

$myCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Dashboard statistics */

$enrolledCount = count($myCourses);

$remainingCount = $totalCourses - $enrolledCount;

/* Course icons */

$icons = [
    1 => "bi-code-slash",
    2 => "bi-globe",
    3 => "bi-window-stack",
    4 => "bi-database",
    5 => "bi-diagram-3",
    6 => "bi-cpu",
    7 => "bi-router",
    8 => "bi-shield-check",
    9 => "bi-terminal"
];

require_once "includes/header.php";

?>

<section class="container py-5">

    <!-- CSRF Token -->

    <input
        type="hidden"
        id="csrfToken"
        value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
    >

    <!-- Welcome Card -->

    <div class="card border-0 shadow-sm p-4 p-md-5 mb-4">

        <div class="row align-items-center g-4">

            <div class="col-md-9">

                <span class="text-primary fw-bold">
                    <i class="bi bi-person-circle"></i>
                    حساب الطالب
                </span>

                <h1 class="fw-bold mt-3"
                    style="color: #142943;">

                    مرحباً،
                    <?= htmlspecialchars($_SESSION["student_name"]) ?>

                </h1>

                <p class="text-muted mb-3">

                    تابع مقرراتك وأدر مسيرتك التعليمية
                    من خلال لوحة التحكم الخاصة بك.

                </p>

                <div class="d-flex flex-wrap gap-3 text-muted">

                    <span>

                        <i class="bi bi-person-badge"></i>

                        الرقم التعريفي:
                        <?= $studentId ?>

                    </span>

                    <span>

                        <i class="bi bi-envelope"></i>

                        <?= htmlspecialchars($_SESSION["student_email"]) ?>

                    </span>

                </div>

            </div>

            <div class="col-md-3 text-center">

                <div class="rounded-circle bg-primary bg-opacity-10
                            d-inline-flex align-items-center
                            justify-content-center"
                     style="width: 110px; height: 110px;">

                    <i class="bi bi-mortarboard-fill text-primary"
                       style="font-size: 3rem;"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- Statistics -->

    <div class="row g-4 mb-5">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm
                        text-center p-4 h-100">

                <i class="bi bi-book-fill text-success fs-1"></i>

                <h2 id="enrolledCount"
                    class="fw-bold text-success mt-3">

                    <?= $enrolledCount ?>

                </h2>

                <p class="text-muted mb-0">
                    المقررات المسجلة
                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm
                        text-center p-4 h-100">

                <i class="bi bi-journal-plus text-primary fs-1"></i>

                <h2 id="remainingCount"
                    class="fw-bold text-primary mt-3">

                    <?= $remainingCount ?>

                </h2>

                <p class="text-muted mb-0">
                    المقررات غير المسجلة
                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm
                        text-center p-4 h-100">

                <i class="bi bi-collection-fill fs-1"
                   style="color: #142943;"></i>

                <h2 id="totalCourses"
                    class="fw-bold mt-3"
                    style="color: #142943;">

                    <?= $totalCourses ?>

                </h2>

                <p class="text-muted mb-0">
                    إجمالي المقررات المتاحة
                </p>

            </div>

        </div>

    </div>

    <!-- My Courses Heading -->

    <div class="d-flex flex-wrap align-items-center
                justify-content-between gap-3 mb-4">

        <div>

            <h3 class="fw-bold mb-2">

                <i class="bi bi-journal-bookmark text-primary"></i>

                مقرراتي الدراسية

            </h3>

            <p class="text-muted mb-0">

                جميع المقررات التي قمت بالتسجيل فيها.

            </p>

        </div>

        <a href="courses.php" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            استعراض المقررات

        </a>

    </div>

    <!-- Operation Message -->

    <div id="dashboardMessage"
         class="alert d-none"
         role="alert"
         aria-live="polite">

    </div>

    <!-- Empty Courses Message -->

    <div id="emptyCourses"
         class="card border-0 shadow-sm text-center p-5
         <?= empty($myCourses) ? "" : "d-none" ?>">

        <i class="bi bi-journal-x text-muted"
           style="font-size: 4rem;"></i>

        <h4 class="fw-bold mt-3">

            لم تسجل في أي مقرر بعد

        </h4>

        <p class="text-muted">

            استعرض المقررات المتاحة وابدأ رحلتك التعليمية.

        </p>

        <div>

            <a href="courses.php"
               class="btn btn-primary">

                <i class="bi bi-book"></i>

                اكتشف المقررات

            </a>

        </div>

    </div>

    <!-- Enrolled Courses -->

    <div class="row g-4" id="myCoursesList">

        <?php foreach ($myCourses as $course): ?>

            <div class="col-md-6 col-lg-4 enrolled-course-item"
                 id="enrolled-course-<?= (int) $course["id"] ?>">

                <div class="card course-card
                            h-100 shadow-sm border-0">

                    <div class="course-cover">

                        <i class="bi <?= $icons[(int) $course["id"]] ?? "bi-book" ?>"></i>

                    </div>

                    <div class="card-body
                                d-flex flex-column p-4">

                        <div class="mb-3">

                            <span class="badge bg-success">

                                <i class="bi bi-check-circle"></i>

                                مسجل في المقرر

                            </span>

                        </div>

                        <h5 class="fw-bold">

                            <?= htmlspecialchars($course["title"]) ?>

                        </h5>

                        <p class="text-muted">

                            <?= htmlspecialchars($course["description"]) ?>

                        </p>

                        <div class="mt-auto">

                            <hr>

                            <div class="small text-muted mb-3">

                                <i class="bi bi-calendar-check"></i>

                                تاريخ التسجيل:

                                <?= date(
                                    "d/m/Y",
                                    strtotime($course["enrolled_at"])
                                ) ?>

                            </div>

                            <!-- Unenroll Button -->

                            <button
                                type="button"
                                class="btn btn-outline-danger
                                       w-100 unenroll-btn"
                                data-course-id="<?= (int) $course["id"] ?>"
                                data-course-title="<?= htmlspecialchars($course["title"], ENT_QUOTES, "UTF-8") ?>"
                            >

                                <i class="bi bi-trash"></i>

                                إلغاء التسجيل

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<?php require_once "includes/footer.php"; ?>
