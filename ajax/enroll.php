
<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../db.php";

/* Validate Request Method */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    header("Allow: POST");

    echo json_encode([
        "success" => false,
        "message" => "طريقة الطلب غير مسموحة."
    ]);

    exit;
}

/* Check Student Authentication */

if (!isset($_SESSION["student_id"])) {

    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "يجب تسجيل الدخول أولاً."
    ]);

    exit;
}

/* CSRF Protection */

if (
    empty($_SESSION["csrf_token"]) ||
    !isset($_POST["csrf_token"]) ||
    !is_string($_POST["csrf_token"]) ||
    !hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"]
    )
) {

    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "الطلب غير صالح، يرجى تحديث الصفحة والمحاولة مجدداً."
    ]);

    exit;
}

/* Get Student ID From Session */

$student_id = (int) $_SESSION["student_id"];

/* Validate Course ID */

$course_id = filter_input(
    INPUT_POST,
    "course_id",
    FILTER_VALIDATE_INT
);

if (!$course_id || $course_id < 1) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "المقرر غير صالح."
    ]);

    exit;
}

try {

    /* Check Course Existence */

    $stmt = $pdo->prepare(
        "SELECT id FROM courses
         WHERE id = ?"
    );

    $stmt->execute([$course_id]);

    if (!$stmt->fetch()) {

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "المقرر غير موجود."
        ]);

        exit;
    }

    /* Check Existing Enrollment */

    $stmt = $pdo->prepare(
        "SELECT id FROM enrollments
         WHERE student_id = ?
         AND course_id = ?"
    );

    $stmt->execute([
        $student_id,
        $course_id
    ]);

    if ($stmt->fetch()) {

        echo json_encode([
            "success" => false,
            "enrolled" => true,
            "message" => "أنت مسجل في هذا المقرر مسبقاً."
        ]);

        exit;
    }

    /* Insert Enrollment */

    $stmt = $pdo->prepare(
        "INSERT INTO enrollments
         (student_id, course_id)
         VALUES (?, ?)"
    );

    $stmt->execute([
        $student_id,
        $course_id
    ]);

    /* Success Response */

    echo json_encode([
        "success" => true,
        "message" => "تم التسجيل في المقرر بنجاح."
    ]);

} catch (PDOException $e) {

    /* Handle Duplicate Enrollment */

    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {

        echo json_encode([
            "success" => false,
            "enrolled" => true,
            "message" => "أنت مسجل في هذا المقرر مسبقاً."
        ]);

        exit;
    }

    /* Log Database Error */

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "حدث خطأ أثناء التسجيل."
    ]);

}
