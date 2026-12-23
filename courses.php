
<?php

session_start();

require_once "db.php";

$pageTitle = "المقررات الدراسية";

/* Generate CSRF Token */

if (empty($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

}

/* Check Student Login */

$isLoggedIn = isset($_SESSION["student_id"]);

/* Get Student Enrolled Courses */

$enrolledCourses = [];

if ($isLoggedIn) {

    $stmt = $pdo->prepare(
        "SELECT course_id FROM enrollments
         WHERE student_id = ?"
    );

    $stmt->execute([$_SESSION["student_id"]]);

    $enrolledCourses = array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );

}

require_once "includes/header.php";

?>

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="text-primary fw-bold">
                رحلتك التعليمية
            </span>

            <h1 class="fw-bold mt-2">
                المقررات الدراسية
            </h1>

            <p class="text-muted">
                استعرض المقررات المتاحة واختر ما يناسب اهتماماتك.
            </p>

        </div>

        <!-- Course Search -->

        <div class="row justify-content-center mb-4">

            <div class="col-md-6">

                <input
                    type="search"
                    id="courseSearch"
                    class="form-control"
                    placeholder="ابحث عن مقرر دراسي..."
                    aria-label="البحث عن مقرر دراسي"
                >

            </div>

        </div>

        <!-- Courses Counter -->

        <div class="mb-4 text-muted">

            <i class="bi bi-book"></i>

            عدد المقررات المتاحة:

            <strong id="courseCount">0</strong>

        </div>

        <!-- Loading Indicator -->

        <div id="coursesLoading"
             class="text-center py-5">

            <div class="spinner-border text-primary"
                 role="status">

                <span class="visually-hidden">
                    جاري التحميل...
                </span>

            </div>

            <p class="text-muted mt-3">
                جاري تحميل المقررات الدراسية...
            </p>

        </div>

        <!-- Loading Error -->

        <div id="coursesError"
             class="alert alert-danger text-center d-none"
             role="alert">

            <i class="bi bi-exclamation-circle"></i>

            تعذر تحميل المقررات، يرجى المحاولة مجدداً.

            <button
                type="button"
                id="retryCourses"
                class="btn btn-outline-danger btn-sm ms-2"
            >
                إعادة المحاولة
            </button>

        </div>

        <!-- Dynamic Courses List -->

        <div
            class="row g-4"
            id="coursesList"
            data-api-url="api/courses.php"
            data-logged-in="<?= $isLoggedIn ? '1' : '0' ?>"
            data-enrolled="<?= htmlspecialchars(
                json_encode($enrolledCourses),
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
            data-csrf-token="<?= htmlspecialchars(
                $_SESSION["csrf_token"],
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

            <!-- Courses Will Be Loaded Using AJAX -->

        </div>

        <!-- No Search Results -->

        <div id="noResults"
             class="text-center py-5 d-none">

            <i class="bi bi-search fs-1 text-muted"></i>

            <h5 class="mt-3">
                لا توجد مقررات مطابقة لبحثك
            </h5>

            <p class="text-muted">
                حاول البحث باستخدام كلمات أخرى.
            </p>

        </div>

        <!-- JavaScript Disabled Message -->

        <noscript>

            <div class="alert alert-warning text-center">

                يرجى تفعيل JavaScript لعرض المقررات الدراسية.

            </div>

        </noscript>

    </div>

</section>

<?php require_once "includes/footer.php"; ?>
