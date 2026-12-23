
<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../db.php";

/* Check Request Method */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    header("Allow: POST");

    echo json_encode([
        "success" => false,
        "message" => "طريقة الطلب غير مسموحة."
    ]);

    exit;
}

/* Check Student Login */

if (!isset($_SESSION["student_id"])) {

    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "يجب تسجيل الدخول أولاً."
    ]);

    exit;
}

/* CSRF Protection */

$csrfToken = $_POST["csrf_token"] ?? "";

if (
    empty($_SESSION["csrf_token"]) ||
    !is_string($csrfToken) ||
    !hash_equals($_SESSION["csrf_token"], $csrfToken)
) {

    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "الطلب غير صالح، يرجى تحديث الصفحة."
    ]);

    exit;
}

/* Get Student ID */

$studentId = (int) $_SESSION["student_id"];

/* Validate Course ID */

$courseId = filter_input(
    INPUT_POST,
    "course_id",
    FILTER_VALIDATE_INT
);

if (!$courseId || $courseId < 1) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "المقرر غير صالح."
    ]);

    exit;
}

try {

    /* Start Database Transaction */

    $pdo->beginTransaction();

    /* Delete Student Enrollment */

    $stmt = $pdo->prepare("
        DELETE FROM enrollments
        WHERE student_id = ?
        AND course_id = ?
    ");

    $stmt->execute([
        $studentId,
        $courseId
    ]);

    /* Check Deleted Rows */

    if ($stmt->rowCount() === 0) {

        $pdo->rollBack();

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "أنت غير مسجل في هذا المقرر."
        ]);

        exit;
    }

    /* Get Enrolled Courses Count */

    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT course_id)
        FROM enrollments
        WHERE student_id = ?
    ");

    $stmt->execute([$studentId]);

    $enrolledCount = (int) $stmt->fetchColumn();

    /* Get Total Courses Count */

    $stmt = $pdo->query("
        SELECT COUNT(*) FROM courses
    ");

    $totalCourses = (int) $stmt->fetchColumn();

    /* Calculate Remaining Courses */

    $remainingCount = $totalCourses - $enrolledCount;

    /* Commit Database Transaction */

    $pdo->commit();

    /* Return Successful Response */

    echo json_encode([
        "success" => true,
        "message" => "تم إلغاء التسجيل في المقرر بنجاح.",
        "enrolled_count" => $enrolledCount,
        "remaining_count" => $remainingCount,
        "total_courses" => $totalCourses
    ]);

} catch (PDOException $e) {

    /* Roll Back Transaction If Active */

    if ($pdo->inTransaction()) {

        $pdo->rollBack();

    }

    /* Log Database Error */

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "حدث خطأ أثناء إلغاء التسجيل."
    ]);

}
