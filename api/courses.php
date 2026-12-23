
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../db.php";

/* Check Request Method */

if ($_SERVER["REQUEST_METHOD"] !== "GET") {

    http_response_code(405);

    header("Allow: GET");

    echo json_encode([
        "success" => false,
        "message" => "طريقة الطلب غير مسموحة."
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

try {

    /* Get All Available Courses */

    $stmt = $pdo->query("
        SELECT id, title, description
        FROM courses
        ORDER BY id ASC
    ");

    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /* Return Courses As JSON Array */

    echo json_encode(
        $courses,
        JSON_UNESCAPED_UNICODE
    );

} catch (PDOException $e) {

    /* Log Database Error */

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "حدث خطأ أثناء تحميل المقررات."
    ], JSON_UNESCAPED_UNICODE);

}
